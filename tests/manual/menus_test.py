import os, re, sys
sys.path.insert(0, os.path.dirname(__file__))
from harness import *
base, email, pw = sys.argv[1].rstrip('/'), sys.argv[2], sys.argv[3]
res = []
def check(n, c, extra=''):
    res.append(bool(c)); print(('PASS ' if c else 'FAIL ') + n + (f'   [{extra}]' if extra and not c else ''))
c = Client(base); c.login(email, pw); anon = Client(base)
def nav():
    m = re.search(r'<nav class="at-mobile-menu-active">(.*?)</nav>', anon.get('/')[2], re.S); return m.group(1) if m else ''
mid = sql("SELECT id FROM menus WHERE location='primary'")
code, h, _ = c.get('/admin/menus'); check('menus index redirects to the primary menu', code == 302)
check('menu editor renders with existing Home item', 'Home' in c.get(f'/admin/menus/{mid}')[2])
sql("INSERT INTO pages (title,slug,template,status,position,is_home,is_system,created_at,updated_at) VALUES ('Test A','test-a','default','published',5,0,0,NOW(),NOW())")
pa = sql("SELECT id FROM pages WHERE slug='test-a'")
T = lambda: c.csrf_meta(f'/admin/menus/{mid}')
def add(**kw):
    d = {'_token': T(), 'label': 'X', 'type': 'url', 'url': '', 'page_id': '', 'target': '_self', 'parent_id': '', 'is_active': '1'}; d.update(kw)
    return c.post(f'/admin/menus/{mid}/items', d)
add(label='Alpha', type='page', page_id=pa)
check('page link appears in the public header with the page address', 'href="/test-a"' in nav() and 'Alpha' in nav())
add(label='Ext', url='https://example.org/x', target='_blank')
check('external link opens in new tab with rel=noopener', re.search(r'href="https://example.org/x"[^>]*target="_blank" rel="noopener"', nav()) is not None)
add(label='Work', url='#')
wid = sql("SELECT id FROM menu_items WHERE label='Work'")
add(label='Case A', url='/a', parent_id=wid); add(label='Case B', url='/b', parent_id=wid)
n = nav()
check('parent with children renders as a dropdown (has-dropdown + submenu markup)', 'has-dropdown' in n and 'at-megamenu-box' in n and 'Case A' in n and 'Case B' in n)
cid = sql("SELECT id FROM menu_items WHERE label='Case A'")
add(label='Deep', url='/d', parent_id=cid)
n = nav(); check('third level renders as grouped columns', 'Deep' in n and n.count('at-megamenu-box') >= 2)
did = sql("SELECT id FROM menu_items WHERE label='Deep'")
r = add(label='Too deep', url='/e', parent_id=did)
check('a 4th level is rejected', sql("SELECT COUNT(*) FROM menu_items WHERE label='Too deep'") == '0')
add(label='Bad', url='javascript:alert(1)'); check('javascript: URL is rejected', sql("SELECT COUNT(*) FROM menu_items WHERE label='Bad'") == '0')
add(label='NoPage', type='page', page_id=''); check('page item without a page is rejected', sql("SELECT COUNT(*) FROM menu_items WHERE label='NoPage'") == '0')
# cycle: make "Work" a child of its own descendant
c.post(f'/admin/menus/{mid}/items/{wid}', {'_token': T(), '_method': 'PUT', 'label': 'Work', 'type': 'url', 'url': '#', 'target': '_self', 'parent_id': cid, 'is_active': '1'})
check('cannot move an item under its own sub-item (cycle blocked)', sql(f"SELECT COALESCE(parent_id,0) FROM menu_items WHERE id={wid}") == '0')
# toggle + order
aid = sql("SELECT id FROM menu_items WHERE label='Alpha'")
c.post(f'/admin/menus/{mid}/items/{aid}/toggle', {'_token': T()}); check('hidden item disappears from the public menu', 'Alpha' not in nav())
c.post(f'/admin/menus/{mid}/items/{aid}/toggle', {'_token': T()})
pos = lambda s: nav().index(s)
before = pos('Alpha') < pos('Ext'); c.post(f'/admin/menus/{mid}/items/{sql("SELECT id FROM menu_items WHERE label=\'Ext\'")}/move', {'_token': T(), 'dir': 'up'})
check('moving an item up changes the public order', before and pos('Ext') < pos('Alpha'))
# edit
c.post(f'/admin/menus/{mid}/items/{aid}', {'_token': T(), '_method': 'PUT', 'label': 'Alpha Renamed', 'type': 'url', 'url': '/new', 'target': '_self', 'parent_id': '', 'is_active': '1'})
check('editing label/target updates the public menu', 'Alpha Renamed' in nav() and 'href="/new"' in nav())
c.post(f'/admin/menus/{mid}/items/{wid}', {'_token': T(), '_method': 'DELETE'})
check('deleting a parent also removes its sub-items', sql("SELECT COUNT(*) FROM menu_items WHERE label IN ('Work','Case A','Case B','Deep')") == '0')
# deleting a page leaves menu intact (FK set null) - item shows no crash
c.post(f'/admin/menus/{mid}/items', {'_token': T(), 'label': 'Linked', 'type': 'page', 'page_id': pa, 'target': '_self', 'parent_id': '', 'is_active': '1'})
sql(f"DELETE FROM pages WHERE id={pa}")
check('deleting a linked page does not break the site or the menu editor', anon.get('/')[0] == 200 and c.get(f'/admin/menus/{mid}')[0] == 200)
sql("DELETE FROM menu_items WHERE label IN ('Alpha Renamed','Ext','Linked')")
e = 'seo@test.local'; p = make_user(e, 'seo-admin'); u = Client(base); u.login(e, p)
check('seo-admin cannot access navigation (403)', u.get('/admin/menus')[0] == 403); sql("DELETE FROM users WHERE email LIKE '%@test.local'")
print(f'\n{sum(res)}/{len(res)} checks passed'); sys.exit(0 if all(res) else 1)
