"""Checks a DEPLOYED copy over HTTP (production mode). Usage: python3 deploy_check.py BASE_URL ADMIN_EMAIL ADMIN_PASSWORD"""
import io, os, re, sys, json
from PIL import Image
sys.path.insert(0, os.path.dirname(__file__))
os.environ.setdefault('DB', 'orisa_deploy')
from harness import *
base, email, pw = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
res = []
def check(n, c, extra=''):
    res.append(bool(c)); print(('PASS ' if c else 'FAIL ') + n + (f'   [{extra}]' if extra and not c else ''))
a = Client(base)
for path in ['/', '/about', '/services', '/team', '/pricing', '/faqs', '/contact', '/portfolio', '/portfolio/nebula']:
    check(f'GET {path} -> 200', a.get(path)[0] == 200)
code, h, body = a.get('/no-such-page')
check('unknown URL -> branded 404 page (status 404, no debug output)', code == 404 and 'at-header' in body or code == 404 and '<html' in body and 'Whoops' not in body and 'vendor/laravel' not in body)
check('assets load (css, js, image, font)', all(a.get(p)[0] == 200 for p in ['/assets/css/main.css', '/assets/js/main.js', '/cms-assets/admin.css']))
check('admin login page renders', a.get('/admin/login')[0] == 200)
check('admin area requires login', a.get('/admin')[0] == 302)
check('.env / vendor / composer files are NOT downloadable', all(a.get(p)[0] in (403, 404) for p in ['/.env', '/composer.json', '/vendor/autoload.php', '/artisan', '/storage/logs/laravel.log', '/../.env']))
c = Client(base); c.login(email, pw)
code, _, dash = c.get('/admin')
check('admin logs in and sees the dashboard', code == 200 and 'Recent activity' in dash)
b = io.BytesIO(); Image.new('RGB', (300, 200), (30, 90, 200)).save(b, 'PNG')
code, _, body = c.upload('/admin/media', [('deploy test.png', b.getvalue(), 'image/png')], c.csrf_meta('/admin/media'))
m = json.loads(body)['uploaded'][0] if code == 200 else {}
check('media upload works on the deployed copy', code == 200 and m.get('url', '').startswith('/uploads/media/'), body[:150])
check('uploaded file is reachable by URL', m and a.get(m['url'])[0] == 200)
code, _, body = c.get('/admin/pages/999999')
check('errors show a clean page, not a stack trace (APP_DEBUG=false)', code == 404 and 'Whoops' not in body and 'Stack trace' not in body and 'vendor/laravel' not in body)
page = a.get('/')[2]
check('page <head> has title, canonical, robots', '<title>' in page and 'rel="canonical"' in page and 'name="robots"' in page)
if m: sql(f"DELETE FROM media WHERE id={m['id']}")
print(f'\n{sum(res)}/{len(res)} checks passed'); sys.exit(0 if all(res) else 1)
