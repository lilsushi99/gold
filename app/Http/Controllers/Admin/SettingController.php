<?php

namespace App\Http\Controllers\Admin;

use App\Cms\SectionContent;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    /** group => [label, [key => [label, kind, help]]] ; kinds: text, textarea, url, email, media, select:a|b, code */
    public const GROUPS = [
        'general' => ['General', [
            'site_name' => ['Website name', 'text', 'Shown in the header, footer and browser tab.'],
            'site_title' => ['Home page title', 'text', 'The title search engines show for your homepage.'],
            'tagline' => ['Tagline', 'text', ''], 'site_description' => ['Website description', 'textarea', 'Used as the default description for search results and in the side panel.'],
            'logo' => ['Logo', 'media', 'Replaces the logo in the header and side panel.'], 'logo_dark' => ['Logo for dark backgrounds', 'media', ''],
            'favicon' => ['Favicon (browser tab icon)', 'media', ''], 'default_image' => ['Default sharing image', 'media', 'Used when a page has no social sharing image.'],
            'default_theme' => ['Default colour mode', 'select:light|dark', 'Visitors can still switch with the sun/moon button; their choice is remembered.'],
        ]],
        'contact' => ['Contact', [
            'contact_email' => ['Email address', 'email', 'Replaces the email shown in the footer.'], 'contact_phone' => ['Telephone', 'text', 'Replaces the phone shown in the footer.'],
            'contact_whatsapp' => ['WhatsApp number', 'text', ''], 'contact_address' => ['Physical address', 'textarea', ''], 'business_hours' => ['Business hours', 'textarea', ''],
        ]],
        'social' => ['Social media', [
            'social_facebook' => ['Facebook', 'url', ''], 'social_instagram' => ['Instagram', 'url', ''], 'social_linkedin' => ['LinkedIn', 'url', ''],
            'social_twitter' => ['X / Twitter', 'url', ''], 'social_youtube' => ['YouTube', 'url', ''], 'social_tiktok' => ['TikTok', 'url', ''],
            'social_behance' => ['Behance', 'url', ''], 'social_dribbble' => ['Dribbble', 'url', ''],
        ]],
        'footer' => ['Footer', [
            'footer_description' => ['Footer description', 'textarea', ''], 'footer_logo' => ['Footer logo', 'media', ''], 'footer_copyright' => ['Copyright text', 'text', 'Replaces the copyright line in the footer.'],
        ]],
        'analytics' => ['Analytics & verification', [
            'ga_id' => ['Google Analytics ID', 'text', 'Looks like G-XXXXXXXXXX'], 'gtm_id' => ['Google Tag Manager ID', 'text', 'Looks like GTM-XXXXXXX'],
            'gsc_verification' => ['Google Search Console verification code', 'text', 'Only the code (content="…" value), not the whole tag.'],
            'bing_verification' => ['Bing Webmaster verification code', 'text', ''],
            'head_scripts' => ['Custom code for the <head>', 'code', 'Advanced. Only Super Administrators can change this.'],
            'body_scripts' => ['Custom code for the end of <body>', 'code', 'Advanced. Only Super Administrators can change this.'],
        ]],
        'seo' => ['Search engines (defaults)', [
            'seo_title' => ['Default page title', 'text', ''], 'seo_description' => ['Default meta description', 'textarea', 'Used by pages that have no description of their own.'],
            'seo_keywords' => ['Default keywords', 'text', ''], 'seo_image' => ['Default social sharing image', 'media', ''],
            'seo_canonical_base' => ['Website address (canonical URL)', 'url', 'e.g. https://www.example.com - no trailing slash.'],
            'seo_author' => ['Author', 'text', ''], 'seo_publisher' => ['Publisher', 'text', ''], 'seo_org_name' => ['Organisation name', 'text', ''],
            'seo_org_logo' => ['Organisation logo', 'media', ''], 'seo_twitter_site' => ['X / Twitter handle', 'text', 'e.g. @orisa'],
            'seo_og_type' => ['Default sharing type', 'select:website|article', ''], 'seo_twitter_card' => ['Default X card', 'select:summary|summary_large_image', ''],
        ]],
        'mail' => ['Email notifications', [
            'mail_notify_enabled' => ['Email me new enquiries', 'bool', 'Requires working mail (SMTP) settings in the server .env file.'],
            'mail_notify_to' => ['Send enquiries to', 'email', ''],
        ]],
    ];

    public function index(Request $r)
    {
        $group = array_key_exists($r->query('tab'), self::GROUPS) ? $r->query('tab') : 'general';

        return view('admin.settings.index', [
            'groups' => self::GROUPS, 'group' => $group, 'values' => Setting::map(),
            'media' => \App\Models\Media::whereIn('id', collect(self::GROUPS[$group][1])->filter(fn ($f) => $f[1] === 'media')->keys()->map(fn ($k) => Setting::get($k))->filter()->all())->get()->keyBy('id'),
            'isSuper' => $r->user()->isSuperAdmin(), 'breadcrumbs' => ['Website Settings' => null],
        ]);
    }

    public function update(Request $r, string $group)
    {
        abort_unless(isset(self::GROUPS[$group]), 404);
        $changed = [];
        $errors = [];
        foreach (self::GROUPS[$group][1] as $key => [$label, $kind]) {
            if (! $r->exists($key) && $kind !== 'bool') {
                continue;
            }
            if ($kind === 'code' && ! $r->user()->isSuperAdmin()) {
                continue;                                   // advanced scripts: Super Administrator only
            }
            $v = $kind === 'bool' ? ($r->boolean($key) ? '1' : '0') : trim(SectionContent::clean((string) $r->input($key), $kind === 'code' ? 10000 : 2000));
            $err = match (true) {
                $v === '' || $kind === 'bool' => null,
                $kind === 'email' => filter_var($v, FILTER_VALIDATE_EMAIL) ? null : 'must be a valid email address.',
                $kind === 'url' => (preg_match('#^https?://[^\s]+$#i', $v) ? null : 'must be a full web address starting with https://'),
                $kind === 'media' => \App\Models\Media::whereKey((int) $v)->exists() ? null : 'file not found.',
                str_starts_with($kind, 'select:') => in_array($v, explode('|', substr($kind, 7)), true) ? null : 'invalid choice.',
                $key === 'ga_id' => preg_match('/^(G|UA|AW)-[A-Za-z0-9\-]{4,20}$/', $v) ? null : 'does not look like a Google Analytics ID (G-XXXXXXXXXX).',
                $key === 'gtm_id' => preg_match('/^GTM-[A-Z0-9]{4,12}$/', $v) ? null : 'does not look like a Tag Manager ID (GTM-XXXXXXX).',
                in_array($key, ['gsc_verification', 'bing_verification'], true) => preg_match('/^[A-Za-z0-9_\-]{10,100}$/', $v) ? null : 'enter just the verification code.',
                $key === 'seo_canonical_base' => null,
                default => null,
            };
            if ($err) {
                $errors[$key] = "{$label} {$err}";
                continue;
            }
            if ($key === 'seo_canonical_base') {
                $v = rtrim($v, '/');
            }
            $row = Setting::where('key', $key)->first();
            if ($row && (string) $row->value !== $v) {
                $changed[] = $key;
                $row->update(['value' => $v === '' ? null : $v]);
            }
        }
        if ($errors) {
            throw ValidationException::withMessages($errors);
        }
        if ($changed) {
            // values may be scripts/ids: log WHICH settings changed, never their values
            ActivityLogger::log('settings.updated', null, 'Updated ' . self::GROUPS[$group][0] . ' settings', ['changed' => $changed]);
        }

        return redirect()->route('admin.settings.index', ['tab' => $group])->with('success', $changed ? 'Settings saved.' : 'Nothing was changed.');
    }
}
