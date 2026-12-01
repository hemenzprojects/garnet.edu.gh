<?php

namespace App\Http\Controllers\Api;

use App\Filament\Pages\HeaderSettings;
use App\Http\Controllers\Controller;
use App\Models\Branding;
use App\Models\Setting;
use App\Support\SocialPlatforms;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeaderController extends Controller
{
    /**
     * Get the header design and the details it displays
     */
    public function index()
    {
        $settings = Setting::where('group', HeaderSettings::GROUP)->pluck('value', 'key');
        $branding = Branding::settings();

        $get = fn (string $key) => $settings->has($key) ? $settings[$key] : HeaderSettings::DEFAULTS[$key][0];
        $flag = fn (string $key) => filter_var($get($key), FILTER_VALIDATE_BOOLEAN);

        $layout = $get('header_layout');

        return response()->json([
            'layout' => array_key_exists($layout, HeaderSettings::LAYOUTS) ? $layout : 'classic',
            'sticky' => $flag('header_sticky'),
            'cta' => $this->cta($get, $flag),
            // Contact details and social links are kept under Branding; the header chooses which to show
            'phone' => $flag('header_show_phone') ? ($branding->contact_phone ?: null) : null,
            'email' => $flag('header_show_email') ? ($branding->contact_email ?: null) : null,
            'social' => $flag('header_show_social') ? SocialPlatforms::fromBranding($branding) : [],
        ]);
    }

    /**
     * The call-to-action button: either a link or a file to download
     */
    private function cta(callable $get, callable $flag): ?array
    {
        if (! $flag('header_cta_enabled') || blank($get('header_cta_text'))) {
            return null;
        }

        if ($get('header_cta_action') === 'download') {
            $file = $get('header_cta_file');

            return filled($file) && Storage::disk('public')->exists($file)
                ? [
                    'text' => $get('header_cta_text'),
                    // Relative to the API base; the frontend adds its public API address
                    'url' => '/header/download',
                    'new_tab' => false,
                    'download' => true,
                ]
                : null;
        }

        return filled($get('header_cta_url'))
            ? [
                'text' => $get('header_cta_text'),
                'url' => $get('header_cta_url'),
                'new_tab' => $flag('header_cta_new_tab'),
                'download' => false,
            ]
            : null;
    }

    /**
     * Send the header button's file as a download rather than opening it in the browser
     */
    public function download()
    {
        $settings = Setting::where('group', HeaderSettings::GROUP)->pluck('value', 'key');
        $get = fn (string $key) => $settings->has($key) ? $settings[$key] : HeaderSettings::DEFAULTS[$key][0];

        // Only while the button is on and set to download, so a retired form stops being served
        abort_unless($this->cta($get, fn (string $key) => filter_var($get($key), FILTER_VALIDATE_BOOLEAN))['download'] ?? false, 404);

        $file = $get('header_cta_file');

        // Name the download after the button, e.g. "become-a-member.pdf"
        return Storage::disk('public')->download($file, Str::slug($get('header_cta_text')) . '.' . pathinfo($file, PATHINFO_EXTENSION));
    }
}
