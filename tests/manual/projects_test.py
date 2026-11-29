import io, json, os, re, sys
from PIL import Image
sys.path.insert(0, os.path.dirname(__file__))
from harness import *
base, email, pw = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
res = []
def check(n, c, extra=''):
    res.append(bool(c)); print(('PASS ' if c else 'FAIL ') + n + (f'   [{extra}]' if extra and not c else ''))
c = Client(base); c.login(email, pw); anon = Client(base)
def png(col):
    b = io.BytesIO(); Image.new('RGB', (600, 400), col).save(b, 'PNG'); return b.getvalue()
tok = c.csrf_meta('/admin/media')
cover = json.loads(c.upload('/admin/media', [('cover.png', png((10, 120, 200)), 'image/png')], tok)[2])['uploaded'][0]
g1 = json.loads(c.upload('/admin/media', [('g1.png', png((200, 10, 10)), 'image/png')], tok)[2])['uploaded'][0]
g2 = json.loads(c.upload('/admin/media', [('g2.png', png((10, 200, 10)), 'image/png')], tok)[2])['uploaded'][0]

check('public portfolio page renders the 6 imported demo projects from the database', anon.get('/portfolio')[2].count('mg-portfolio-item anim-zoomin-wrap') == 6)
check('filter buttons are built from the database categories', all(x in anon.get('/portfolio')[2] for x in ['UI / UX Design', 'Photography', 'Digital Marketing']))
check('admin project list renders', c.get('/admin/projects')[0] == 200 and 'Noirform' in c.get('/admin/projects')[2])
check('project creation form renders', c.get('/admin/projects/create')[0] == 200)

form = {'title': 'Zen Garden', 'slug': 'zen-garden', 'client': 'Zen Co', 'category': 'Brand Strategy', 'completed_on': '2025-03-10', 'role': 'Lead', 'duration': '3 weeks',
        'summary': 'A calm rebrand', 'tags': 'branding, strategy , branding', 'project_url': 'https://zen.example.com', 'intro': 'Intro text here.',
        'content': 'First paragraph.\n\nSecond <b>bold</b> paragraph.<script>alert(1)</script>', 'quote': 'Great work', 'quote_author': 'Ann', 'quote_role': 'CEO, Zen',
        'cover_media_id': cover['id'], 'gallery[]': [g1['id'], g2['id']], 'position': 0, 'status': 'draft', 'is_featured': '1',
        'seo[title]': 'Zen Garden Case Study | Acme', 'seo[description]': 'How we rebranded Zen Co in three weeks.', 'seo[canonical_url]': 'https://example.com/zen', 'seo[og_title]': 'Zen OG'}
def post(path, extra=None, method=None):
    d = dict(form); d.update(extra or {}); d['_token'] = c.csrf_meta('/admin/projects/create')
    if method: d['_method'] = method
    return c.post(path, d)
code, h, _ = post('/admin/projects')
pid = sql("SELECT id FROM projects WHERE slug='zen-garden'")
check('project created (draft)', code == 302 and pid and sql(f"SELECT status FROM projects WHERE id={pid}") == 'draft')
check('tags are cleaned (commas, trimmed, de-duplicated)', json.loads(sql(f"SELECT tags FROM projects WHERE id={pid}")) == ['branding', 'strategy'])
check('rich text is sanitised on save (script removed, <b> kept)', '<script' not in sql(f"SELECT content FROM projects WHERE id={pid}") and '<b>bold</b>' in sql(f"SELECT content FROM projects WHERE id={pid}"))
check('draft project: 404 for visitors, not in public grid', anon.get('/portfolio/zen-garden')[0] == 404 and 'Zen Garden' not in anon.get('/portfolio')[2])
code, _, body = c.get('/portfolio/zen-garden?preview=1')
check('admin can preview the draft project (banner + noindex)', code == 200 and 'PREVIEW' in body and 'noindex' in body)
check('anonymous ?preview=1 on draft is still 404', anon.get('/portfolio/zen-garden?preview=1')[0] == 404)

post(f'/admin/projects/{pid}', {'status': 'published'}, 'PUT')
code, _, page = anon.get('/portfolio/zen-garden')
check('published project is live', code == 200)
check('detail shows title, summary, client, year, role, duration, intro', all(x in page for x in ['Zen Garden', 'A calm rebrand', 'Zen Co', '2025', 'Lead', '3 weeks', 'Intro text here.']))
check('detail shows case-study HTML, quote, live link', '<b>bold</b>' in page and 'Great work' in page and 'https://zen.example.com' in page and 'alert(1)' not in page)
check('gallery slider contains the chosen images', page.count(g1['url']) >= 1 and page.count(g2['url']) >= 1)
check('SEO: custom title, description, canonical, OG title in <head>', '<title>Zen Garden Case Study | Acme</title>' in page and 'How we rebranded Zen Co in three weeks.' in page and 'rel="canonical" href="https://example.com/zen"' in page and 'content="Zen OG"' in page)
check('related projects section is shown', 'Related projects' in page)
grid = anon.get('/portfolio')[2]
check('new project appears in the public grid with its cover and a new filter button', 'Zen Garden' in grid and cover['url'] in grid and 'data-filter="brand-strategy"' in grid and 'data-category="brand-strategy"' in grid)
check('card shows tags', '>branding<' in grid and '>strategy<' in grid)

post(f'/admin/projects/{pid}', {'title': 'Zen Garden Renamed', 'status': 'published', 'seo[noindex]': '1', 'seo[title]': ''}, 'PUT')
page = anon.get('/portfolio/zen-garden')[2]
check('edit is reflected immediately; noindex honoured; empty SEO title falls back', 'Zen Garden Renamed' in page and 'content="noindex,follow"' in page and 'Zen Garden Renamed - ' in page)
check('invalid live URL (javascript:) rejected', (post(f'/admin/projects/{pid}', {'project_url': 'javascript:alert(1)', 'status': 'published'}, 'PUT'), sql(f"SELECT project_url FROM projects WHERE id={pid}"))[1] == 'https://zen.example.com')
check('invalid canonical rejected', (post(f'/admin/projects/{pid}', {'seo[canonical_url]': 'ftp://x', 'status': 'published'}, 'PUT'), sql("SELECT canonical_url FROM seo_metadata WHERE seoable_type LIKE '%Project'"))[1] == 'https://example.com/zen')
check('duplicate slug rejected', (post('/admin/projects', {'slug': 'zen-garden', 'title': 'Dupe'}), sql("SELECT COUNT(*) FROM projects WHERE slug='zen-garden'"))[1] == '1')
check('bad slug rejected', (post('/admin/projects', {'slug': 'Bad Slug!', 'title': 'X'}), sql("SELECT COUNT(*) FROM projects WHERE title='X'"))[1] == '0')
check('media used by a project cannot be deleted', 'cannot be deleted' in (c.post(f"/admin/media/{cover['id']}", {'_token': c.csrf_meta(f"/admin/media/{cover['id']}"), '_method': 'DELETE'}) and c.get(f"/admin/media/{cover['id']}")[2]) or sql(f"SELECT COUNT(*) FROM media WHERE id={cover['id']}") == '1')
check('search and filters work in the admin list', 'Zen Garden Renamed' in c.get('/admin/projects?q=zen')[2] and 'Zen Garden' not in c.get('/admin/projects?status=draft')[2])
post(f'/admin/projects/{pid}', {'status': 'draft'}, 'PUT')
check('unpublishing removes it from the public site again', anon.get('/portfolio/zen-garden')[0] == 404 and 'Zen Garden' not in anon.get('/portfolio')[2])
c.post(f'/admin/projects/{pid}', {'_token': c.csrf_meta(f'/admin/projects/{pid}/edit'), '_method': 'DELETE'})
check('project can be deleted (SEO row removed too)', sql(f"SELECT COUNT(*) FROM projects WHERE id={pid}") == '0' and sql("SELECT COUNT(*) FROM seo_metadata WHERE seoable_type LIKE '%Project'") == '0')
check('filter button disappears when the last project of a category is gone', 'brand-strategy' not in anon.get('/portfolio')[2])
check('activity log has project events', int(sql("SELECT COUNT(*) FROM activity_logs WHERE action LIKE 'project.%'")) >= 3)
check('imported demo cover images are template files (never deleted from disk)', all(os.path.exists('public/' + p) for p in sql("SELECT path FROM media WHERE path LIKE 'assets/%'").split()))
e = 'seo@test.local'; p = make_user(e, 'seo-admin'); u = Client(base); u.login(e, p)
check('seo-admin cannot access portfolio manager (403)', u.get('/admin/projects')[0] == 403)
sql("DELETE FROM users WHERE email LIKE '%@test.local'")
print(f'\n{sum(res)}/{len(res)} checks passed'); sys.exit(0 if all(res) else 1)
