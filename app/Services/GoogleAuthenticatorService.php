<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Support\Facades\Hash;
use InvalidArgumentException;
use PragmaRX\Google2FA\Google2FA;

class GoogleAuthenticatorService
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();

        $this->google2fa->setWindow(1);
        $this->google2fa->setOneTimePasswordLength(6);
        $this->google2fa->setKeyRegeneration(30);
    }

    public function generateSecret(): string
    {
        return $this->google2fa->generateSecretKey(32);
    }

    public function generateQrCodeDataUri(
        string $secret,
        string $account,
        string $issuer = 'ZAPCODEX Bakery'
    ): string {
        $label = rawurlencode($issuer . ':' . $account);

        $uri = 'otpauth://totp/' . $label . '?' . http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => 'SHA1',
            'digits' => 6,
            'period' => 30,
        ], '', '&', PHP_QUERY_RFC3986);

        $writer = new Writer(
            new ImageRenderer(
                new RendererStyle(300, 4),
                new SvgImageBackEnd()
            )
        );

        $svg = $writer->writeString($uri);

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    public function verifyCode(
        string $secret,
        string $code,
        ?int $lastUsedStep = null
    ): int|false {
        $code = trim($code);

        if (!preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        $oldStep = $lastUsedStep ?? -1;

        $result = $this->google2fa->verifyKeyNewer(
            $secret,
            $code,
            $oldStep,
            1
        );

        return is_int($result) ? $result : false;
    }

    public function generateRecoveryCodes(int $count = 10): array
    {
        if ($count < 1 || $count > 10) {
            throw new InvalidArgumentException(
                'Recovery code count must be between 1 and 10.'
            );
        }

        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(5)));
        }

        return $codes;
    }

    public function hashRecoveryCode(string $code): string
    {
        return Hash::make(strtoupper(trim($code)));
    }

    public function verifyRecoveryCode(
        string $code,
        string $storedHash
    ): bool {
        return Hash::check(
            strtoupper(trim($code)),
            $storedHash
        );
    }
}
