<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleAuthenticatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class TwoFactorController extends Controller
{
    private function currentUser(): User
    {
        return auth('web')->user();
    }

    private function rateLimitKey(
        User $user,
        Request $request,
        string $action
    ): string {
        return 'admin-2fa-' . $action . ':' . $user->id . ':' . $request->ip();
    }

    private function checkRateLimit(string $key): void
    {
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Too many attempts. Please try again in one minute.',
            ]);
        }
    }

    private function validateAttempt(
        array $data,
        array $rules,
        string $key
    ): array {
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        return $validator->validated();
    }

    private function verifyPasswordAndCode(
        User $user,
        string $password,
        string $code,
        GoogleAuthenticatorService $authenticator
    ): bool {
        if (!Hash::check($password, $user->password)) {
            return false;
        }

        if (preg_match('/^\d{6}$/', $code)) {
            $matchedStep = $authenticator->verifyCode(
                $user->two_factor_secret,
                $code,
                $user->two_factor_last_used_step
            );

            if ($matchedStep === false) {
                return false;
            }

            $user->two_factor_last_used_step = $matchedStep;
            $user->save();

            return true;
        }

        if (!preg_match('/^[A-F0-9]{10}$/', $code)) {
            return false;
        }

        $recoveryCodes = $user->recoveryCodes()
            ->whereNull('used_at')
            ->lockForUpdate()
            ->get();

        foreach ($recoveryCodes as $recoveryCode) {
            if (
                $authenticator->verifyRecoveryCode(
                    $code,
                    $recoveryCode->code_hash
                )
            ) {
                $recoveryCode->used_at = now();
                $recoveryCode->save();

                return true;
            }
        }

        return false;
    }

    public function showSetup(Request $request)
    {
        return redirect()->route('admin.settings.security-access');
    }
    public function setup(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ) {
        $user = $this->currentUser();

        if ($user->two_factor_enabled_at) {
            return redirect()
                ->route('admin.settings.security-access')
                ->with('error', 'Google Authenticator is already enabled.');
        }

        DB::transaction(function () use ($user, $authenticator) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$lockedUser->two_factor_enabled_at &&
                !$lockedUser->two_factor_pending_secret
            ) {
                $lockedUser->two_factor_pending_secret =
                    $authenticator->generateSecret();

                $lockedUser->save();
            }
        });

        return redirect()
            ->route('admin.settings.security-access')
            ->with(
                'success',
                'Scan the QR code and verify your authenticator code to activate two-factor authentication.'
            );
    }

    public function confirmSetup(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ) {
        $user = $this->currentUser();

        $key = $this->rateLimitKey($user, $request, 'setup');

        $this->checkRateLimit($key);

        $validated = $this->validateAttempt(
            $request->all(),
            [
                'code' => ['required', 'regex:/^\d{6}$/'],
            ],
            $key
        );

        $recoveryCodes = [];

        $activated = DB::transaction(function () use (
            $user,
            $validated,
            $authenticator,
            &$recoveryCodes
        ) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $lockedUser->two_factor_enabled_at ||
                !$lockedUser->two_factor_pending_secret
            ) {
                return false;
            }

            $matchedStep = $authenticator->verifyCode(
                $lockedUser->two_factor_pending_secret,
                $validated['code'],
                null
            );

            if ($matchedStep === false) {
                return false;
            }

            $recoveryCodes = $authenticator->generateRecoveryCodes(10);

            $lockedUser->two_factor_secret =
                $lockedUser->two_factor_pending_secret;

            $lockedUser->two_factor_pending_secret = null;
            $lockedUser->two_factor_enabled_at = now();
            $lockedUser->two_factor_last_used_step = $matchedStep;

            $lockedUser->save();

            $lockedUser->recoveryCodes()->delete();

            foreach ($recoveryCodes as $code) {
                $lockedUser->recoveryCodes()->create([
                    'code_hash' => $authenticator->hashRecoveryCode($code),
                ]);
            }

            return true;
        });

        if (!$activated) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'code' => 'The authenticator code is invalid. Please try again.',
            ]);
        }

        RateLimiter::clear($key);

        return redirect()
            ->route('admin.settings.security-access')
            ->with('success', 'Google Authenticator enabled successfully.')
            ->with('two_factor_recovery_codes', $recoveryCodes);
    }

    public function disable(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ) {
        $user = $this->currentUser();

        $key = $this->rateLimitKey($user, $request, 'disable');

        $this->checkRateLimit($key);

        $validated = $this->validateAttempt(
            $request->all(),
            [
                'password' => ['required', 'string'],
                'code' => ['required', 'regex:/^(?:\d{6}|[A-F0-9]{10})$/'],
            ],
            $key
        );

        $disabled = DB::transaction(function () use (
            $user,
            $validated,
            $authenticator
        ) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !$lockedUser->two_factor_enabled_at ||
                !$lockedUser->two_factor_secret
            ) {
                return false;
            }

            if (!$this->verifyPasswordAndCode(
                $lockedUser,
                $validated['password'],
                $validated['code'],
                $authenticator
            )) {
                return false;
            }

            $lockedUser->recoveryCodes()->delete();

            $lockedUser->two_factor_secret = null;
            $lockedUser->two_factor_pending_secret = null;
            $lockedUser->two_factor_enabled_at = null;
            $lockedUser->two_factor_last_used_step = null;

            $lockedUser->save();

            return true;
        });

        if (!$disabled) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'code' => 'Password or authenticator/recovery code is invalid.',
            ]);
        }

        RateLimiter::clear($key);

        return redirect()
            ->route('admin.settings.security-access')
            ->with('success', 'Two-factor authentication has been disabled successfully. Your next login will require only your email and password.');
    }}




