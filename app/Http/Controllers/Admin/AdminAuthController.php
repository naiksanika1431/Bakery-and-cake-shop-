<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\GoogleAuthenticatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    private const PENDING_USER = 'admin_2fa_pending_user_id';
    private const PENDING_REMEMBER = 'admin_2fa_remember';
    private const PENDING_INTENDED = 'admin_2fa_intended_url';
    private const PENDING_STARTED = 'admin_2fa_started_at';
    private const PENDING_LOGIN_TYPE = 'admin_2fa_login_type';

    private function clearPendingChallenge(Request $request): void
    {
        $request->session()->forget([
            self::PENDING_USER,
            self::PENDING_REMEMBER,
            self::PENDING_INTENDED,
            self::PENDING_STARTED,
            self::PENDING_LOGIN_TYPE,
        ]);
    }

    private function dashboardUrl(User $user): string
    {
        return $user->role?->role_code === 'super_admin'
            ? route('super-admin.dashboard')
            : route('admin.dashboard');
    }

    private function safeIntendedUrl(
        Request $request,
        mixed $candidate,
        User $user
    ): string {
        $fallback = $this->dashboardUrl($user);

        if (
            !is_string($candidate) ||
            trim($candidate) === '' ||
            preg_match('/[\x00-\x1F\x7F\\\\]/', $candidate)
        ) {
            return $fallback;
        }

        $candidate = trim($candidate);
        $parts = parse_url($candidate);

        if ($parts === false) {
            return $fallback;
        }

        if (isset($parts['host'])) {
            if (
                strtolower($parts['host']) !== strtolower($request->getHost()) ||
                isset($parts['user']) ||
                isset($parts['pass']) ||
                !isset($parts['scheme']) ||
                !in_array(strtolower($parts['scheme']), ['http', 'https'], true)
            ) {
                return $fallback;
            }
        } elseif (
            isset($parts['scheme']) ||
            !str_starts_with($candidate, '/') ||
            str_starts_with($candidate, '//')
        ) {
            return $fallback;
        }

        $path = $parts['path'] ?? '/';

        if (
            !str_starts_with($path, '/') ||
            str_starts_with($path, '//')
        ) {
            return $fallback;
        }

        $safeUrl = $path;

        if (isset($parts['query'])) {
            $safeUrl .= '?' . $parts['query'];
        }

        if (isset($parts['fragment'])) {
            $safeUrl .= '#' . $parts['fragment'];
        }

        return $safeUrl;
    }

    private function validStaffAccount(User $user): bool
    {
        $user->load(['role', 'company', 'branch']);

        return
            $user->role &&
            $user->role->is_active &&
            $user->company &&
            $user->company->is_active &&
            $user->branch &&
            $user->branch->is_active &&
            (int) $user->branch->company_id === (int) $user->company_id;
    }

    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get(self::PENDING_USER);
        $startedAt = $request->session()->get(self::PENDING_STARTED);

        if (
            !$userId ||
            !$startedAt ||
            now()->timestamp - (int) $startedAt > 300
        ) {
            $this->clearPendingChallenge($request);

            return null;
        }

        return User::find($userId);
    }

    public function showSuperAdminLogin(Request $request)
    {
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->role?->role_code === 'super_admin') {
                return redirect()->route('super-admin.dashboard');
            }

            Auth::guard('web')->logout();
        }

        if ($request->session()->get(self::PENDING_LOGIN_TYPE) === 'super_admin'
            && $request->session()->has(self::PENDING_USER)) {
            return redirect()->route('admin.two-factor.challenge');
        }

        return view('super-admin.auth.login');
    }

    public function superAdminLogin(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ) {
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->role?->role_code === 'super_admin') {
                return redirect()->route('super-admin.dashboard');
            }

            Auth::guard('web')->logout();
        }

        $this->clearPendingChallenge($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', strtolower(trim($credentials['email'])))->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password is incorrect.',
            ]);
        }

        $user->load('role');

        if (
            $user->role?->role_code !== 'super_admin' ||
            !$this->validStaffAccount($user)
        ) {
            throw ValidationException::withMessages([
                'email' => 'Only an active Super Admin account can use this login page.',
            ]);
        }

        $remember = $request->boolean('remember');
        $intendedUrl = route('super-admin.dashboard');

        if ($user->two_factor_enabled_at && $user->two_factor_secret) {
            $request->session()->regenerate();

            $request->session()->put([
                self::PENDING_USER => $user->id,
                self::PENDING_REMEMBER => $remember,
                self::PENDING_INTENDED => $intendedUrl,
                self::PENDING_STARTED => now()->timestamp,
                self::PENDING_LOGIN_TYPE => 'super_admin',
            ]);

            return redirect()->route('admin.two-factor.challenge');
        }

        Auth::guard('web')->login($user, $remember);

        $request->session()->regenerate();

        return redirect()->route('super-admin.dashboard');
    }
    public function showLogin(Request $request)
    {
        if (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();

            if ($user->role?->role_code === 'super_admin') {
                Auth::guard('web')->logout();

                $this->clearPendingChallenge($request);

                $request->session()->invalidate();
                $request->session()->regenerateToken();
            } else {
                return redirect()->to($this->dashboardUrl($user));
            }
        }

        if ($request->session()->has(self::PENDING_USER)) {
            return redirect()->route('admin.two-factor.challenge');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request, GoogleAuthenticatorService $authenticator)
    {
        if (Auth::guard('web')->check()) {
            return redirect()->to(
                $this->dashboardUrl(Auth::guard('web')->user())
            );
        }

        $this->clearPendingChallenge($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = strtolower(trim($credentials['email']));

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'The email address or password is incorrect.',
            ]);
        }

        $user->load('role');

        if ($user->role?->role_code === 'super_admin') {
            throw ValidationException::withMessages([
                'email' => 'Please use the Super Admin login page.',
            ]);
        }

        if (!$this->validStaffAccount($user)) {
            throw ValidationException::withMessages([
                'email' => 'Your staff account is inactive or not properly configured. Please contact the administrator.',
            ]);
        }

        $remember = $request->boolean('remember');

        $intendedUrl = $this->safeIntendedUrl(
            $request,
            $request->session()->get(
                'url.intended',
                $this->dashboardUrl($user)
            ),
            $user
        );

        if ($user->two_factor_enabled_at && $user->two_factor_secret) {
            Auth::guard('web')->logout();

            $request->session()->regenerate();

            $request->session()->put([
                self::PENDING_USER => $user->id,
                self::PENDING_REMEMBER => $remember,
                self::PENDING_INTENDED => $intendedUrl,
                self::PENDING_STARTED => now()->timestamp,
            ]);

            return redirect()->route('admin.two-factor.challenge');
        }

        Auth::guard('web')->login($user, $remember);

        $request->session()->regenerate();

        return redirect()->to($intendedUrl);
    }

    public function showTwoFactorChallenge(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return redirect()->to(
                $this->dashboardUrl(Auth::guard('web')->user())
            );
        }

        $user = $this->pendingUser($request);

        if (!$user || !$this->validStaffAccount($user)) {
            $loginRoute = $request->session()->get(self::PENDING_LOGIN_TYPE) === 'super_admin'
                ? 'super-admin.login'
                : 'admin.login';

            $this->clearPendingChallenge($request);

            return redirect()
                ->route($loginRoute)
                ->withErrors([
                    'email' => 'Your login session expired. Please sign in again.',
                ]);
        }

        return view('admin.auth.two-factor-challenge');
    }

    public function verifyTwoFactorChallenge(
        Request $request,
        GoogleAuthenticatorService $authenticator
    ) {
        $user = $this->pendingUser($request);

        if (!$user || !$this->validStaffAccount($user)) {
            $loginRoute = $request->session()->get(self::PENDING_LOGIN_TYPE) === 'super_admin'
                ? 'super-admin.login'
                : 'admin.login';

            $this->clearPendingChallenge($request);

            return redirect()
                ->route($loginRoute)
                ->withErrors([
                    'email' => 'Your login session expired. Please sign in again.',
                ]);
        }

        $rateLimitKey = 'admin-2fa:' . $user->id . ':' . $request->ip();

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            throw ValidationException::withMessages([
                'code' => 'Too many verification attempts. Please try again in one minute.',
            ]);
        }

        $validator = Validator::make($request->all(), [
            'code' => ['required', 'string', 'min:6', 'max:20'],
        ]);

        if ($validator->fails()) {
            RateLimiter::hit($rateLimitKey, 60);

            throw ValidationException::withMessages(
                $validator->errors()->toArray()
            );
        }

        $validated = $validator->validated();
        $code = strtoupper(trim($validated['code']));

        $verified = DB::transaction(function () use (
            $user,
            $code,
            $authenticator
        ) {
            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->first();

            if (
                !$lockedUser ||
                !$lockedUser->two_factor_enabled_at ||
                !$lockedUser->two_factor_secret
            ) {
                return false;
            }

            if (preg_match('/^\d{6}$/', $code)) {
                $matchedStep = $authenticator->verifyCode(
                    $lockedUser->two_factor_secret,
                    $code,
                    $lockedUser->two_factor_last_used_step
                );

                if ($matchedStep === false) {
                    return false;
                }

                $lockedUser->two_factor_last_used_step = $matchedStep;
                $lockedUser->save();

                return true;
            }

            if (!preg_match('/^[A-F0-9]{10}$/', $code)) {
                return false;
            }

            $recoveryCodes = $lockedUser->recoveryCodes()
                ->whereNull('used_at')
                ->lockForUpdate()
                ->get();

            foreach ($recoveryCodes as $recoveryCode) {
                if ($authenticator->verifyRecoveryCode(
                    $code,
                    $recoveryCode->code_hash
                )) {
                    $recoveryCode->used_at = now();
                    $recoveryCode->save();

                    return true;
                }
            }

            return false;
        });

        if (!$verified) {
            RateLimiter::hit($rateLimitKey, 60);

            throw ValidationException::withMessages([
                'code' => 'The authenticator code or recovery code is invalid.',
            ]);
        }

        RateLimiter::clear($rateLimitKey);

        $remember = (bool) $request->session()->get(
            self::PENDING_REMEMBER,
            false
        );

        $intendedUrl = $this->safeIntendedUrl(
            $request,
            $request->session()->get(
                self::PENDING_INTENDED,
                $this->dashboardUrl($user)
            ),
            $user
        );

        $user->refresh();

        $this->clearPendingChallenge($request);

        Auth::guard('web')->login($user, $remember);

        $request->session()->regenerate();

        return redirect()->to($intendedUrl);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $this->clearPendingChallenge($request);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('success', 'You have been logged out successfully.');
    }
}








