<?php

namespace App\Services;

use App\Cms\SectionContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/** Reads the shared "seo[...]" form panel and stores it in seo_metadata for any model (page, project, post...). */
class SeoForm
{
    public static function save(Model $model, Request $r): void
    {
        $in = $r->input('seo');
        if (! is_array($in)) {
            return;
        }
        $v = fn ($k, $max = 500) => ($s = trim(SectionContent::clean((string) ($in[$k] ?? ''), $max))) === '' ? null : $s;
        $canonical = $v('canonical_url');
        if ($canonical && ! preg_match('#^https?://[^\s]+$#i', $canonical)) {
            throw ValidationException::withMessages(['seo.canonical_url' => 'The canonical address must be a full web address starting with https://']);
        }
        foreach (['og_image_id'] as $k) {
            if (! empty($in[$k]) && ! \App\Models\Media::whereKey((int) $in[$k])->exists()) {
                throw ValidationException::withMessages(["seo.{$k}" => 'Chosen image not found.']);
            }
        }
        $card = $v('twitter_card', 30);
        $model->seo()->updateOrCreate([], [
            'title' => $v('title', 255), 'description' => $v('description'), 'keywords' => $v('keywords'), 'canonical_url' => $canonical,
            'robots_index' => ! $r->boolean('seo.noindex'), 'robots_follow' => ! $r->boolean('seo.nofollow'),
            'og_title' => $v('og_title', 255), 'og_description' => $v('og_description'), 'og_image_id' => ! empty($in['og_image_id']) ? (int) $in['og_image_id'] : null,
            'og_type' => $v('og_type', 30), 'twitter_card' => in_array($card, ['summary', 'summary_large_image'], true) ? $card : null,
            'twitter_title' => $v('twitter_title', 255), 'twitter_description' => $v('twitter_description'),
        ]);
    }
}
