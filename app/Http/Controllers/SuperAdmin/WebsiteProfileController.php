<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WebsiteProfileController extends Controller
{
    private function authorizeSuperAdmin(): void
    {
        abort_unless(
            Auth::guard('web')->user()?->role?->role_code === 'super_admin',
            403,
            'Only Super Admin can access Website Profile.'
        );
    }

    private function settings(): WebsiteSetting
    {
        $companyId = Auth::guard('web')->user()?->company_id;

        abort_unless($companyId, 403, 'Your account is not assigned to a company.');

        return WebsiteSetting::firstOrCreate(
            ['company_id' => $companyId],
            ['website_name' => 'ZAPCODEX Bakery & Cake Shop']
        );
    }

    public function index()
    {
        $this->authorizeSuperAdmin();

        $websiteSetting = $this->settings();

        return view('super-admin.website-profile.index', compact('websiteSetting'));
    }

    public function update(Request $request)
    {
        $this->authorizeSuperAdmin();

        $websiteSetting = $this->settings();

        $validated = $request->validate([
            'website_name' => ['required', 'string', 'max:255'],
            'website_title' => ['nullable', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30'],

            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string', 'max:255'],
            'state' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:255'],
            'postal_code' => ['nullable', 'string', 'max:20'],

            'primary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'secondary_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'background_color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],

            'facebook_url' => ['nullable', 'url', 'max:255'],
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'youtube_url' => ['nullable', 'url', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],

            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ]);

        $websiteSetting->update($validated);

        return redirect()
            ->route('super-admin.website-profile.index')
            ->with('success', 'Website Profile updated successfully.');
    }

    public function uploadLogo(Request $request)
    {
        $this->authorizeSuperAdmin();

        $request->validate([
            'logo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $websiteSetting = $this->settings();

        $image = $request->file('logo');
        $directory = 'website/' . $websiteSetting->company_id;

        $logoPath = $image->store($directory, 'public');

        try {
            $faviconPath = $this->generateFavicon($image, $directory);

            $oldLogo = $websiteSetting->logo;
            $oldFavicon = $websiteSetting->favicon;

            $websiteSetting->update([
                'logo' => $logoPath,
                'favicon' => $faviconPath,
            ]);

            if ($oldLogo) {
                Storage::disk('public')->delete($oldLogo);
            }

            if ($oldFavicon) {
                Storage::disk('public')->delete($oldFavicon);
            }
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($logoPath);
            throw $exception;
        }

        return redirect()
            ->route('super-admin.website-profile.index')
            ->with('success', 'Website logo uploaded and favicon generated successfully.');
    }

    private function generateFavicon($image, string $directory): string
    {
        abort_unless(
            extension_loaded('gd'),
            500,
            'GD extension is required to generate the website favicon.'
        );

        $mime = $image->getMimeType();

        $source = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($image->getRealPath()),
            'image/png' => @imagecreatefrompng($image->getRealPath()),
            'image/webp' => function_exists('imagecreatefromwebp')
                ? @imagecreatefromwebp($image->getRealPath())
                : false,
            default => false,
        };

        if (!$source) {
            abort(422, 'Unable to process the uploaded logo image.');
        }

        $size = 64;
        $favicon = imagecreatetruecolor($size, $size);

        imagealphablending($favicon, false);
        imagesavealpha($favicon, true);

        $transparent = imagecolorallocatealpha($favicon, 255, 255, 255, 127);
        imagefill($favicon, 0, 0, $transparent);

        $width = imagesx($source);
        $height = imagesy($source);

        // Center-crop the logo into a square.
        $cropSize = min($width, $height);
        $sourceX = (int) (($width - $cropSize) / 2);
        $sourceY = (int) (($height - $cropSize) / 2);

        imagecopyresampled(
            $favicon,
            $source,
            0,
            0,
            $sourceX,
            $sourceY,
            $size,
            $size,
            $cropSize,
            $cropSize
        );

        // Make the four corners transparent.
        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                $dx = $x - 31.5;
                $dy = $y - 31.5;

                if (($dx * $dx) + ($dy * $dy) > (31.5 * 31.5)) {
                    imagesetpixel($favicon, $x, $y, $transparent);
                }
            }
        }

        $filename = $directory . '/favicon-' . Str::uuid() . '.png';
        $fullPath = storage_path('app/public/' . $filename);

        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $saved = imagepng($favicon, $fullPath);

        imagedestroy($source);
        imagedestroy($favicon);

        if (!$saved) {
            abort(500, 'Unable to save the generated favicon.');
        }

        return $filename;
    }
    public function removeLogo()
    {
        $this->authorizeSuperAdmin();

        $websiteSetting = $this->settings();

        if ($websiteSetting->logo) {
            Storage::disk('public')->delete($websiteSetting->logo);
        }

        if ($websiteSetting->favicon) {
            Storage::disk('public')->delete($websiteSetting->favicon);
        }

        $websiteSetting->update([
            'logo' => null,
            'favicon' => null,
        ]);

        return redirect()
            ->route('super-admin.website-profile.index')
            ->with('success', 'Website logo and favicon removed successfully.');
    }
}