#!/usr/bin/env python3
"""Portfolio: page sections (slot-based) + Blade for the card/detail markup (taken from the original) + demo project data.
Called from build_pages.py. Layout chosen: portfolio-1 (filterable grid) + portfolio-details-1."""
import json, re, sys
from pathlib import Path
sys.path.insert(0, str(Path(__file__).parent))
from slotify import parse, raw_of, slotify

ROOT = Path(__file__).resolve().parents[2]
SRC = ROOT / '1.Orisa HTML Template'
COMP = ROOT / 'resources/views/components'


def find(node, pred):
    if node.kind == 'el' and pred(node):
        return node
    for k in node.kids:
        r = find(k, pred)
        if r: return r


def cls(n): return (re.search(r'class="([^"]*)"', n.open) or [None, ''])[1] if n.kind == 'el' else ''


def build(write_section, URL_MAP):
    s = (SRC / 'portfolio-1.html').read_text(encoding='utf-8').replace('\r\n', '\n')
    # ---------------- list page sections ----------------
    a = s.index('<!-- portfolio-1 section 1 -->'); b = s.index('<!-- About section 7 -->'); c = s.index('</main>')
    main1 = s[a:b]
    gi = main1.index('<!-- beautify ignore:start -->'); gj = main1.index('<!-- beautify ignore:end -->') + len('<!-- beautify ignore:end -->')
    items_html = main1[gi:gj]
    main1 = main1[:gi] + '<x-cms-portfolio-grid />' + main1[gj:]
    main1 = re.sub(r'(<div class="filter-portfolio[^>]*>).*?(</div>)', r'\1<x-cms-portfolio-filters />\2', main1, count=1, flags=re.S)
    write_section('portfolio_main', 'Portfolio heading, filters and project grid', 'portfolio', main1)
    write_section('portfolio_cta', 'Call-to-action', 'portfolio', s[b:c])

    # ---------------- demo projects (imported into the database by ProjectSeeder; NOT hardcoded in templates) ----------------
    cats = dict((k, v) for k, v in re.findall(r'data-filter="(\w+)">([^<]+)<', s) if k != 'all')
    projects = []
    for blk in re.split(r'(?=<div class="mg-portfolio-item )', items_html)[1:]:
        key = re.search(r'data-category="([^"]+)"', blk).group(1)
        projects.append({
            'title': re.search(r'at-title-text">([^<]+)<', blk).group(1).strip(),
            'summary': re.search(r'<p class="fz-font-lg neutral-500">([^<]+)</p>', blk).group(1).replace('&amp;', '&').strip(),
            'category': cats.get(key, key), 'image': re.search(r'src="([^"]+)"', blk).group(1),
            'tags': re.findall(r'<li><a href="#">([^<]+)</a></li>', blk)})
    # richer text for the first project from the original detail page
    d = (SRC / 'portfolio-details-1.html').read_text(encoding='utf-8').replace('\r\n', '\n')
    detail_imgs = re.findall(r'src="(assets/imgs/pages/img-1[78]\d\.webp)"', d)
    intro = re.search(r'<p class="fz-font-2xl fw-400 neutral-900 mt-40">([^<]+)</p>', d).group(1)
    outcome = re.search(r'<p class="fz-font-xl fw-500 neutral-900 mt-40">([^<]+)</p>', d).group(1)
    quote = re.search(r'<p class="fz-3xl neutral-900 fw-400">([^<]+)</p>', d).group(1)
    bullets = re.findall(r'<li class="neutral-950">([^<]+)</li>', d)
    for i, p in enumerate(projects):
        p['slug'] = re.sub(r'[^a-z0-9]+', '-', p['title'].lower()).strip('-')
        p['client'] = p['title'] + ' Labs'; p['completed_on'] = f'{2024 - i % 3}-0{1 + i}-15'; p['role'] = 'Design & Strategy'; p['duration'] = f'{6 + i} Weeks'
        p['intro'] = intro.replace('Nebula', p['title']); p['gallery'] = detail_imgs[:5] or [p['image']]
        p['content'] = '<p>' + outcome.replace('Nebula', p['title']) + '</p>' + ('<ul>' + ''.join(f'<li>{b}</li>' for b in bullets[:4]) + '</ul>' if bullets else '')
        p['quote'] = quote.strip('“”').replace('&amp;', '&'); p['quote_author'] = 'Elena Morrison'; p['quote_role'] = f'Creative Director, {p["client"]}'
        p['is_featured'] = i < 3
    (ROOT / 'database/content').mkdir(parents=True, exist_ok=True)
    (ROOT / 'database/content/projects.json').write_text(json.dumps(projects, indent=1, ensure_ascii=False), encoding='utf-8')

    # ---------------- card component (original markup, DB fields) ----------------
    first = re.split(r'(?=<div class="mg-portfolio-item )', items_html)[1]
    first = re.sub(r'(<div class="mg-portfolio-item[^"]*"\s+data-category=")[^"]*"', r'\1{{ $project->category_slug }}"', first)
    first = re.sub(r'href="portfolio-details-1.html"', 'href="{{ $project->path() }}"', first)
    first = re.sub(r'src="assets/imgs/pages/[^"]+" alt="[^"]*"', 'src="{{ $project->cover?->url }}" alt="{{ $project->cover?->alt_text ?: $project->title }}"', first)
    first = re.sub(r'(at-title-text">)[^<]+(<)', r'\1{{ $project->title }}\2', first)
    first = re.sub(r'(<p class="fz-font-lg neutral-500">)[^<]+(</p>)', r'\1{{ $project->summary }}\2', first)
    first = re.sub(r'(<ul class="d-flex justify-content-md-end flex-wrap text-nowrap">).*?(</ul>)', r'\1@foreach (($project->tags ?? []) as $tag)<li><a href="#">{{ $tag }}</a></li>@endforeach\2', first, flags=re.S)
    first = first.replace('&', '&amp;') if False else first
    (COMP / 'cms-portfolio-item.blade.php').write_text(first.strip() + '\n', encoding='utf-8')

    # ---------------- detail page (original markup, DB fields) ----------------
    root = parse(d)
    sec1 = find(root, lambda n: 'sec-1-portfolio-details-1' in cls(n))
    sec2 = find(root, lambda n: 'sec-2-portfolio-details-1' in cls(n))
    kids = [k for k in sec1.kids if k.kind == 'el']
    head = raw_of(kids[0])                       # container: title + info rows + intro
    swiper = raw_of(kids[1])                     # gallery slider
    content_container = kids[2]
    card = raw_of(find(content_container, lambda n: cls(n).strip() == 'col-lg-5'))
    testimonial = raw_of(find(sec1, lambda n: 'testimonial-author' in cls(n)))
    # header
    head = re.sub(r'(<h1[^>]*>)Nebula(<sup)', r'\1{{ $project->title }}\2', head)
    head = head.replace('Fashion Brand Identity Design', '{{ $project->summary }}')
    head = re.sub(r'<a href="#" class="border-bottom-900 d-inline-block">(.*?)</a>', r'@if ($project->project_url)<a href="{{ $project->project_url }}" target="_blank" rel="noopener" class="border-bottom-900 d-inline-block">\1</a>@endif', head, count=1, flags=re.S)
    for label, expr in [('Client', '$project->client'), ('Release Date', '$project->completed_on?->format(\'Y\')'), ('Role', '$project->role'), ('Duration', '$project->duration')]:
        head = re.sub(r'(<div class="d-flex justify-content-between border-bottom-100 py-4">\s*<p class="fz-font-md neutral-900 mb-0">' + label + r'</p>\s*<p class="fz-font-lg fw-600 mb-0 neutral-900">)[^<]*(</p>\s*</div>)',
                      lambda m: '@if (' + expr + ')' + m.group(1) + '{{ ' + expr + ' }}' + m.group(2) + '@endif', head, flags=re.S)
    head = re.sub(r'(<p class="fz-font-2xl fw-400 neutral-900 mt-40">)[^<]*(</p>)', r'@if ($project->intro)\1{{ $project->intro }}\2@endif', head)
    # gallery
    slide = re.search(r'<div class="swiper-slide">.*?</div>\s*</div>\s*</div>', swiper, re.S).group(0)
    slide = re.sub(r'src="[^"]+" alt="[^"]*"', 'src="{{ $img->url }}" alt="{{ $img->alt_text ?: $project->title }}"', slide)
    swiper = re.sub(r'(<div class="swiper-wrapper">).*(</div>\s*</div>\s*$)', lambda m: m.group(1) + '@foreach ($gallery as $img)' + slide + '@endforeach' + m.group(2), swiper, flags=re.S)
    card = re.sub(r'<h[1-6][^>]*>[^<]+</h[1-6]>', lambda m: re.sub(r'>[^<]+<', '>Overview<', m.group(0), count=1), card, count=1)
    testimonial = re.sub(r'(<p class="fz-3xl neutral-900 fw-400">)[^<]*(</p>)', r'\1“{{ $project->quote }}”\2', testimonial)
    testimonial = re.sub(r'(testimonial-content-author-name[^>]*>)[^<]*(</p>)', r'\1{{ $project->quote_author }}\2', testimonial)
    testimonial = re.sub(r'(testimonial-content-author-position[^>]*>)[^<]*(</p>)', r'\1{{ $project->quote_role }}\2', testimonial)
    # related projects (section 2)
    rel_head = raw_of(find(sec2, lambda n: n.name == 'div' and cls(n).strip() == 'col-12'))
    item = find(sec2, lambda n: 'alt-portfolio-item' in cls(n)); item_col = raw_of(find(sec2, lambda n: cls(n).startswith('col-lg-4')))
    item_col = re.sub(r'href="portfolio-details-1.html"', 'href="{{ $rel->path() }}"', item_col)
    item_col = re.sub(r'src="assets/imgs/pages/[^"]+" alt="[^"]*"', 'src="{{ $rel->cover?->url }}" alt="{{ $rel->title }}"', item_col)
    item_col = re.sub(r'(rounded-pill text-white fz-font-label">)[^<]*(</span>)', r'\1{{ $rel->category }}\2', item_col)
    item_col = re.sub(r'(<h2 class="fw-400 fz-font-3xl text-white mb-0 mt-20">)[^<]*(</h2>)', r'\1{{ $rel->summary }}\2', item_col)
    item_col = re.sub(r'(<p class="text-white fz-font-md mb-0 mt-10 text-truncate-2 des">)[^<]*(</p>)', r'\1{{ \\Illuminate\\Support\\Str::limit(strip_tags((string) $rel->intro), 110) }}\2', item_col)
    item_col = re.sub(r'(common-underline">)[^<]*(</a>)', r'\1{{ $rel->title }}\2', item_col)
    sec2_open = re.match(r'<div[^>]*>', raw_of(sec2)).group(0)
    body = (re.match(r'<div[^>]*>', raw_of(sec1)).group(0) +
            head + '@if ($gallery->isNotEmpty())' + swiper + '@endif' +
            '<div class="container"><div class="row">' + card +
            '<div class="col-lg-7"><div class="project-content fz-font-xl neutral-900">{!! $project->contentHtml !!}</div>'
            '@if ($project->quote)<div class="py-3 border-bottom-100"></div>' + testimonial + '@endif</div></div></div></div>' +
            '@if ($related->isNotEmpty())' + sec2_open + '<div class="container"><div class="row"><div class="col-12">' + rel_head.split('>', 1)[1].rsplit('</div>', 1)[0] +
            '</div></div><div class="row mt-30">@foreach ($related as $rel)' + item_col + '@endforeach</div></div></div>@endif')
    (ROOT / 'resources/views/portfolio').mkdir(parents=True, exist_ok=True)
    (ROOT / 'resources/views/portfolio/show.blade.php').write_text(body + '\n', encoding='utf-8')
    return {'portfolio': {'title': 'Portfolio', 'slug': 'portfolio', 'template': 'default', 'is_system': True,
                          'sections': [('portfolio_main', 'Portfolio heading, filters and project grid'), ('portfolio_cta', 'Call-to-action')]}}
