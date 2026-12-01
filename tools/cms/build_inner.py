#!/usr/bin/env python3
"""Inner pages: shared inner header/footer variants + automatic section splitting of each page's <main>."""
import re, sys
from pathlib import Path
sys.path.insert(0, str(Path(__file__).parent))
from slotify import parse, raw_of

ROOT = Path(__file__).resolve().parents[2]
SRC = ROOT / '1.Orisa HTML Template'

# html file -> (slug, title)
PAGES = {'about-1.html': ('about', 'About'), 'services-1.html': ('services', 'Services'), 'team.html': ('team', 'Team'),
         'pricing.html': ('pricing', 'Pricing'), 'faqs.html': ('faqs', 'FAQs'), 'contact-1.html': ('contact', 'Contact'), '404.html': ('404', 'Page not found')}


def between(src, start, end):
    i = src.index(start); j = src.index(end, i + len(start)); return src[i:j + len(end)]


def label_for(node, n):
    txt = re.sub(r'<[^>]+>', ' ', raw_of(node))
    m = re.search(r'\b[A-Z][A-Za-z’\'&/,\- ]{6,60}', re.sub(r'\s+', ' ', txt))
    return (m.group(0).strip()[:48] if m else f'Section {n}')


def build(write_section, URL_MAP):
    s = (SRC / 'about-1.html').read_text(encoding='utf-8').replace('\r\n', '\n')
    header = between(s, '<header>', '</header>')
    header = re.sub(r'(<nav class="at-mobile-menu-active">).*?(</nav>)', r'\1<x-cms-menu location="primary" />\2', header, flags=re.S)
    write_section('global_header_inner', 'Header (inner pages)', 'global', header)
    write_section('global_footer_inner', 'Footer (inner pages)', 'global', between(s, '<footer class="footer-fixed-bottom', '</footer>'))
    pages = {}
    for fname, (slug, title) in PAGES.items():
        src = (SRC / fname).read_text(encoding='utf-8').replace('\r\n', '\n')
        main = between(src, '<main', '</main>')
        inner = main[main.index('>') + 1:main.rindex('</main>')]
        root = parse(inner)
        secs = []
        for n, k in enumerate([k for k in root.kids if k.kind == 'el'], 1):
            stype = f'{slug}_{n}'.replace('-', '_')
            lbl = label_for(k, n)
            write_section(stype, f'{title}: {lbl}', slug, raw_of(k))
            secs.append((stype, lbl))
        pages[slug] = {'title': title, 'slug': slug, 'template': 'inner', 'is_system': True, 'sections': secs}
    return pages
