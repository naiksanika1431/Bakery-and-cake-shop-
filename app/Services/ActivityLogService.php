<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ActivityLogService
{
    /**
     * Record an activity performed by an authenticated user.
     */
    public function log(
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        array $properties = [],
        ?int $branchId = null,
        ?int $companyId = null
    ): ActivityLog {
        $user = Auth::guard('web')->user();

        $subjectCompanyId = $subject && isset($subject->company_id)
            ? (int) $subject->company_id
            : null;

        $subjectBranchId = $subject && isset($subject->branch_id)
            ? (int) $subject->branch_id
            : null;

        $request = request();

        return ActivityLog::create([
            'company_id' => $companyId
                ?? $subjectCompanyId
                ?? ($user?->company_id ? (int) $user->company_id : null),

            'branch_id' => $branchId
                ?? $subjectBranchId
                ?? ($user?->branch_id ? (int) $user->branch_id : null),

            'user_id' => $user?->id,

            'action' => Str::limit(trim($action), 50, ''),
            'module' => Str::limit(trim($module), 100, ''),
            'description' => Str::limit(trim($description), 2000, ''),

            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),

            'properties' => $this->sanitizeProperties($properties),

            'ip_address' => $request->ip(),
            'user_agent' => Str::limit(
                (string) $request->userAgent(),
                1000,
                ''
            ),
        ]);
    }

    /**
     * Remove sensitive information before storing properties.
     */
    private function sanitizeProperties(array $properties): array
    {
        $sensitiveKeys = [
            'password',
            'password_confirmation',
            'current_password',
            'token',
            'access_token',
            'refresh_token',
            'secret',
            'api_key',
            'authorization',
            'cookie',
            'session',
            'gateway_response',
            'gateway_transaction_id',
            'card_number',
            'cvv',
            'otp',
            'recovery_code',
            'remember_token',
            'two_factor_secret',
            'two_factor_pending_secret',
            'phone',
            'mobile',
            'email',
            'address',
            'date_of_birth',
            'emergency_contact',
        ];

        $clean = [];

        foreach ($properties as $key => $value) {
            $normalizedKey = strtolower((string) $key);

            $isSensitive = collect($sensitiveKeys)->contains(
                fn ($sensitiveKey) =>
                    str_contains($normalizedKey, $sensitiveKey)
            );

            if ($isSensitive) {
                continue;
            }

            if (is_array($value)) {
                $clean[$key] = $this->sanitizeProperties($value);
                continue;
            }

            if (is_bool($value) || is_int($value) || is_float($value) || $value === null) {
                $clean[$key] = $value;
                continue;
            }

            if (is_string($value)) {
                $clean[$key] = Str::limit($value, 500, '');
            }
        }

        return $clean;
    }
}