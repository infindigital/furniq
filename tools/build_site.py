#!/usr/bin/env python3
"""
Build the static site and the WordPress theme from one set of templates.

  design/templates/*.html   the pages (small token language, see below)
  design/slugs.json         product photo -> page address
  assets/                   css, js, fonts, images (used by both outputs)
  wordpress-theme/furniq-fusion/demo/furniq-products.csv   the products

Usage:  python3 tools/build_site.py      (needs Pillow for new product photos)
Output: *.html pages at the root of the repository
        wordpress-theme/furniq-fusion/parts/generated, inc/fields.php, assets
        wordpress-theme/furniq-fusion.zip

Tokens in templates
  {#section id|Panel|Title#}   Customizer section for the fields that follow
  [[t:id|text]]                editable text      [[i:id|img/x.webp]]  editable image
  [[u:id|shop]]                editable link      ((shop))  fixed link   ((a:img/x))  asset
  {{name}}                     dynamic block (see STATIC and THEME)   {{i:name}}  icon
"""
import csv
import html
import json
import math
import os
import re
import shutil
import zipfile
from urllib.parse import quote

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
THEME = os.path.join(ROOT, 'wordpress-theme', 'furniq-fusion')
TPL = os.path.join(ROOT, 'design', 'templates')
SITE = 'https://furniqfusion.com/'
PER_PAGE = 16

GLOBALS = [
    ('phone', 'Phone number (as shown)', 'text', '+91 6361896366'),
    ('email_footer', 'Email', 'text', 'furniqfusion@gmail.com'),
    ('hours', 'Working hours', 'html', 'Monday – Saturday: 8:00 am – 4:00 pm<br>Sunday: 9:00 am – 5:00 pm'),
    ('address', 'Address (empty = not shown)', 'html', ''),
    ('whatsapp_number', 'WhatsApp number (digits only, with country code)', 'text', '916361896366'),
    ('whatsapp_message', 'WhatsApp greeting message', 'text', 'Hello Furniq Fusion Furniture, '),
    ('product_whatsapp_link', 'Product page WhatsApp link (leave empty to use the number above)', 'url', ''),
    ('facebook', 'Facebook URL', 'url', 'https://www.facebook.com/profile.php?id=100063745702502'),
    ('instagram', 'Instagram URL', 'url', 'https://www.instagram.com/furniq_fusion'),
    ('twitter', 'X / Twitter URL (# = hidden)', 'url', '#'),
    ('linkedin', 'LinkedIn URL (# = hidden)', 'url', '#'),
    ('form_recipient', 'Send form enquiries to (email, empty = site admin email)', 'text', ''),
]
G = {g[0]: g[3] for g in GLOBALS}
PHONE_HREF = '+' + G['whatsapp_number']
WA = 'https://api.whatsapp.com/send?phone=%s&text=' % G['whatsapp_number']

# Categories shown in the Shop menu and as chips on the shop pages: slug, label.
MENU_CATS = [('sofa', 'Sofas'), ('cot', 'Cots'), ('dining-table', 'Dining tables'), ('chair', 'Chairs'), ('wardrobe', 'Wardrobes'),
             ('blinds-and-curtains', 'Blinds & curtains'), ('glass-work', 'Glass work'), ('fusion', 'Fusion')]
HOME_PRODUCTS = ['luxury-sofa', 'the-velora-luxe-accent-chair', 'aurav-modern-walnut-dining-table-set',
                 'ivory-luxe-upholstered-designer-cot-with-gold-finish-frame', 'amber-crown-311-luxury-sofa-set',
                 'premium-wingback-lounge-chair', 'premium-solid-wood-cot', 'modern-office-glass-work']

ICONS = {
    'search': '<circle cx="11" cy="11" r="6.5"/><path d="m16 16 5 5"/>',
    'heart': '<path d="M12 20.5C5 15.6 3 12.3 3 8.900A4.7 4.7 0 0 1 12 7a4.7 4.7 0 0 1 9 1.900c0 3.4-2 6.7-9 11.600Z"/>',
    'bag': '<path d="M5 8h14l1 12.500H4L5 8Z"/><path d="M8.5 10.500V7a3.5 3.5 0 0 1 7 0v3.5"/>',
    'menu': '<path d="M4 7h16M4 12h16M4 17h16"/>',
    'close': '<path d="m6 6 12 12M18 6 6 18"/>',
    'check': '<path d="m5 12.5 4.5 4.500L19 7.5"/>',
    'down': '<path d="m6 9 6 6 6-6"/>',
    'arrow': '<path d="M4 12h16m-6-6 6 6-6 6"/>',
    'image': '<rect x="3.5" y="5" width="17" height="14" rx="2"/><path d="m4 16 5-5 4 4 2.5-2.500L20 17"/>',
    'gem': '<path d="M7 4.500h10L21 9.5 12 20 3 9.5 7 4.500ZM3 9.500h18M9 9.5 12 20l3-10.5-3-5-3 5Z"/>',
    'ruler': '<path d="m3 16.5 13.5-13.500L21 7.5 7.5 21 3 16.500ZM6.5 13l2 2M9.5 10l3 3M12.5 7l2 2"/>',
    'truck': '<path d="M2.5 6h11.500v10.500H2.500zM14 9.500h4l3.5 3.500v3.500H14"/><circle cx="7" cy="17.5" r="2"/><circle cx="17.5" cy="17.5" r="2"/>',
    'sofa': '<path d="M5 11V8.500A2.5 2.5 0 0 1 7.5 6h9A2.5 2.5 0 0 1 19 8.500V11M12 6v7M5.5 13.500h13M5.5 13.500V13a1.8 1.8 0 0 0-3.5 0v4h20v-4a1.8 1.8 0 0 0-3.5 0v.5M4 17v1.500M20 17v1.5"/>',
    'bed': '<path d="M4 11.500V7a1.5 1.5 0 0 1 1.5-1.500h13A1.5 1.5 0 0 1 20 7v4.500M2.5 18.500v-4.500a2.5 2.5 0 0 1 2.5-2.500h14a2.5 2.5 0 0 1 2.5 2.500v4.500M2.5 16h19M6.5 11.500V9.500h4.500v2M13 11.500V9.500h4.500v2"/>',
    'dining': '<path d="M6.5 10h11M12 10v8M9.5 18h5M2.5 6.500l1 6.500h4V18M3.5 13v5M21.5 6.500l-1 6.500h-4V18M20.5 13v5"/>',
    'chair': '<path d="M7 12V6a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v6M6 12h12v3.500H6zM4.5 9.500v6M19.5 9.500v6M7.5 15.5 6.5 20M16.5 15.500l1 4.5"/>',
    'wardrobe': '<path d="M4 3.500h16v15.500H4zM12 3.500V19M4 15h16M10 8.500v2.500M14 8.500v2.500M6 19v1.500M18 19v1.5"/>',
    'curtain': '<path d="M3 4h18M5 4v16h3.500c0-5 2.5-7 2.5-16M19 4v16h-3.500c0-5-2.5-7-2.5-16M5 14h4.500M19 14h-4.5"/>',
    'glass': '<path d="M4 3.500h16v17H4zM12 3.500v17M10 11v3M14 11v3M6 8l2.5-2.500M15 8l2.5-2.5"/>',
    'vase': '<path d="M9.5 3.500h5M10 3.500c0 3-.5 4-1.5 6S6.5 13 6.5 15.500c0 3 2 5 3.5 5h4c1.5 0 3.5-2 3.5-5 0-2.5-1-4-2-6s-1.5-3-1.5-6"/>',
    'whatsapp': '<path d="M4 20l1.2-4A8 8 0 1 1 8.2 19L4 20Z"/><path d="M9 8.500c-.5 3 3 6.5 6.5 6.500l.8-1.7-2-1.1-1 .9c-1.2-.5-2-1.3-2.5-2.500l.9-1-1.1-2L9 8.500Z" fill="currentColor" stroke="none"/>',
    'facebook': '<path d="M14 21v-8h3l.5-3.500H14V7.500c0-1.2.5-2 2-2h1.700V2.700C17 2.6 16.2 2.5 15.3 2.500c-2.9 0-4.8 1.7-4.8 4.700v2.300h-3V13h3v8"/>',
    'instagram': '<rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><path d="M16.8 7.200h.01"/>',
    'twitter': '<path d="M4 4l16 16M20 4 4 20"/>',
    'linkedin': '<path d="M5 9.500V20M5 5v.01M10 20V9.500M10 14c0-3 1.5-4.5 4-4.500s4 1.5 4 4.500v6"/>',
}


def icon(name):
    return '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true">%s</svg>' % ICONS[name]


def wave():
    """The fine gold ribbon behind the dark sections."""
    out = []
    for n in range(20):
        t = n / 19
        y = 40 * math.sin(t * math.pi) + 60 * t
        out.append('<path d="M0 %.0f C 210 %.0f 330 %.0f 470 %.0f S 660 %.0f 760 %.0f" opacity="%.2f"/>' % (
            300 - 14 * t, 330 - y, 310 - y * 1.3, 205 - y * .9 + 26 * t, 120 - y * .3, 20 + 165 * t, .85 - .7 * t))
    return ('<svg class="wave" viewBox="0 0 760 340" fill="none" stroke="url(#gw)" stroke-width="1" aria-hidden="true"><defs><linearGradient id="gw">'
            '<stop offset="0" stop-color="#d99f4f" stop-opacity="0"/><stop offset=".6" stop-color="#f0c27b"/><stop offset="1" stop-color="#d99f4f" stop-opacity=".35"/>'
            '</linearGradient></defs>%s</svg>' % ''.join(out))


def read(name):
    with open(os.path.join(TPL, name + '.html'), encoding='utf-8') as f:
        return f.read()


def write(path, s):
    os.makedirs(os.path.dirname(path), exist_ok=True)
    with open(path, 'w', encoding='utf-8') as f:
        f.write(s)


esc = lambda s: html.escape(s, quote=True)
slugify = lambda s: re.sub(r'[^a-z0-9]+', '-', s.lower()).strip('-')

# ------------------------------------------------------------ products

KEEP = {'p', 'ul', 'ol', 'li', 'strong', 'b', 'em', 'i', 'br', 'h2', 'h3', 'h4'}


def clean(s):
    """Descriptions were pasted from other tools: keep the words and simple formatting only."""
    s = re.sub(r'(?is)<(script|style|svg|button)\b.*?</\1>', '', s).replace('\\n', '\n')
    s = re.sub(r'<(/?)(\w+)[^>]*>', lambda m: '<%s%s>' % (m.group(1), m.group(2).lower()) if m.group(2).lower() in KEEP else ' ', s)
    s = re.sub(r'<h[2-4]>', '<h3>', re.sub(r'</h[2-4]>', '</h3>', s))
    for _ in range(3):
        s = re.sub(r'<(p|li|ul|ol|strong|b|em|i|h3)>(\s|&nbsp;|<br>)*</\1>', '', s)
    s = re.sub(r'[ \t]+', ' ', s).strip()
    if s and not s.startswith('<'):
        s = '<p>' + re.sub(r'\n\s*\n', '</p><p>', s) + '</p>'
    return s


plain = lambda s: re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', s))).strip()


def find_photo(url):
    """Largest copy of a product photo that is in the repository."""
    rel = 'wp-content/' + url.split('wp-content/')[-1]
    base, ext = os.path.splitext(rel)
    for c in [rel] + [base + '-%dx%d' % (n, n) + ext for n in (1024, 768, 600, 300)]:
        if os.path.exists(os.path.join(ROOT, c)):
            return c
    return None


def photo(src, name, size):
    out = 'products/%s.webp' % name
    path = os.path.join(ROOT, 'assets', out)
    if not os.path.exists(path):
        from PIL import Image
        os.makedirs(os.path.dirname(path), exist_ok=True)
        im = Image.open(os.path.join(ROOT, src)).convert('RGBA')
        bg = Image.new('RGBA', im.size, (240, 236, 230, 255))
        bg.alpha_composite(im)
        im = bg.convert('RGB')
        im.thumbnail((size, size), Image.LANCZOS)
        im.save(path, quality=78, method=5)
    return out


def load_products():
    slugs = json.load(open(os.path.join(ROOT, 'design', 'slugs.json'), encoding='utf-8'))
    out = []
    for r in csv.DictReader(open(os.path.join(THEME, 'demo', 'furniq-products.csv'), encoding='utf-8')):
        urls = [u.strip() for u in r['Images'].split(',') if u.strip()]
        slug = slugs.get(urls[0].split('wp-content/')[-1]) or slugify(r['Name'])
        cats = [tuple(p.strip() for p in c.split('>')) for c in r['Categories'].split(',') if c.strip()]
        name = r['Name'].strip() or '%s sofa' % cats[0][-1]
        if not cats and ' Cot' in name:
            cats = [('Cot',)]
        shots = [p for p in map(find_photo, urls) if p]
        short, full = clean(r['Short description']), clean(r['Description'])
        out.append(dict(
            slug=slug, name=name, cats=cats, tags=[t.strip() for t in r['Tags'].split(',') if t.strip()],
            short=short or full, full=full if short and plain(full) != plain(short) else '',
            card=photo(shots[0], slug, 600) if shots else '',
            shots=[photo(s, '%s-%d' % (slug, i), 1000) for i, s in enumerate(shots, 1)]))
    return sorted(out, key=lambda p: p['name'].lower())


def main_cat(p):
    names = {s: l for s, l in MENU_CATS}
    tops = [c[0] for c in p['cats']]
    if 'chair' in p['name'].lower() and 'Chair' in tops:
        return 'chair', names['chair']
    for s, _ in MENU_CATS:
        for t in tops:
            if slugify(t) == s:
                return s, names[s]
    return (slugify(tops[0]), tops[0]) if tops else ('', 'Furniture')


cat_path = lambda parts: '/'.join(slugify(p) for p in parts)

# ------------------------------------------------------- template engine

FIELDS, SECTIONS = {}, {}


class Target:
    """Turns tokens into final markup. Subclasses decide what a field, link or block becomes."""

    def render(self, name, ctx=None):
        self.section = None
        return self.expand(read(name), ctx or {})

    def expand(self, s, ctx):
        def token(m):
            sec, field, link, block = m.groups()
            if sec:
                sid, panel, title = sec.split('|')
                SECTIONS.setdefault(sid, dict(panel=panel, title=title, priority=len(SECTIONS) + 1))
                self.section = sid
                return ''
            if field:
                typ, rest = field.split(':', 1)
                fid, default = rest.split('|', 1)
                return self.field({'t': 'text', 'i': 'image', 'u': 'url'}[typ], fid, default)
            if link:
                return self.asset(link[2:]) if link.startswith('a:') else self.link(link)
            if block.startswith('i:'):
                return icon(block[2:])
            if block == 'wave':
                return wave()
            if block == 'contact_block':
                return self.expand(read('contact_block'), ctx)
            return self.block(block, ctx)
        return re.sub(r'\{#section (.+?)#\}\n?|\[\[(.+?)\]\]|\(\(([a-z][^)]*)\)\)|\{\{(.+?)\}\}', token, s)


# ------------------------------------------------------------ static site

class Static(Target):
    def __init__(self, products):
        self.products = products
        self.by_slug = {p['slug']: p for p in products}
        self.pages = []
        self.cats, self.tags = {}, {}
        for p in products:
            for c in p['cats']:
                for n in range(1, len(c) + 1):
                    lst = self.cats.setdefault(cat_path(c[:n]), (c[n - 1], []))[1]
                    if p not in lst:
                        lst.append(p)
            for t in p['tags']:
                self.tags.setdefault(slugify(t), (t, []))[1].append(p)
        # tag pages that exist on the site
        self.tags = {k: v for k, v in self.tags.items() if os.path.isdir(os.path.join(ROOT, 'product-tag', k))}

    def link(self, t):
        if t.startswith(('#', 'http')):
            return t
        if t == 'home':
            return self.base + 'index.html'
        if t == 'shop':
            return self.base + 'shop/index.html'
        kind, rest = t.split(':', 1)
        if kind == 'term':
            tax, slug = rest.split(':')
            return self.base + tax.replace('product_cat', 'product-category').replace('product_tag', 'product-tag') + '/' + slug + '/index.html'
        return self.base + {'page': '', 'product': 'product/'}[kind] + rest + '/index.html'

    def asset(self, p):
        return self.base + 'assets/' + p

    def field(self, typ, fid, default):
        return self.asset(default) if typ == 'image' else self.link(default) if typ == 'url' else esc(default)

    def data(self, p):
        return esc(json.dumps(dict(id=p['slug'], name=p['name'], url=self.link('product:' + p['slug']), img=self.asset(p['card']) if p['card'] else ''), ensure_ascii=False))

    def card(self, p):
        img = ('<img src="%s" width="600" height="600" alt="%s" loading="lazy">' % (self.asset(p['card']), esc(p['name']))) if p['card'] \
            else '<span class="noimg">%sPhoto on request</span>' % icon('sofa' if main_cat(p)[0] == 'sofa' else 'wardrobe')
        return ('<li class="card" data-product="%s"><div class="card-img">%s</div>'
                '<button class="tool heart" type="button" data-toggle="saved" aria-pressed="false" aria-label="Save %s">%s</button>'
                '<div class="card-body"><div><h3><a href="%s">%s</a></h3><p>%s</p></div>'
                '<button class="add" type="button" data-toggle="enquiry" aria-pressed="false" aria-label="Add %s to enquiry list">%s</button></div></li>') % (
            self.data(p), img, esc(p['name']), icon('heart'), self.link('product:' + p['slug']), esc(p['name']), esc(main_cat(p)[1]), esc(p['name']), icon('bag'))

    def grid(self, items, cls=''):
        return '<ul class="grid %s">%s</ul>' % (cls, '\n'.join(map(self.card, items)))

    def block(self, b, c):
        p = c.get('product')
        simple = dict(phone=G['phone'], phone_digits=PHONE_HREF, email_footer=G['email_footer'], hours=G['hours'], address='', cart_link='',
                      logo_url=self.base + 'assets/img/logo-light.png', whatsapp_url=esc(WA + quote(G['whatsapp_message'])),
                      send_label='Send on WhatsApp', search_action=self.link('shop'), search_hidden='')
        if b in simple:
            return simple[b]
        if b == 'menu':
            items = [('Home', 'home', 'home'), ('Shop', 'shop', 'shop'), ('About', 'page:about', 'about'), ('Blog', 'page:blog', 'blog'), ('FAQ', 'page:faq', 'faq'), ('Contact', 'page:contact', 'contact')]
            out = []
            for label, t, key in items:
                on = key == c.get('active')
                sub = '<ul class="sub">%s</ul>' % ''.join('<li><a href="%s">%s</a></li>' % (self.link('term:product_cat:' + s), esc(l)) for s, l in MENU_CATS) if key == 'shop' else ''
                out.append('<li%s><a href="%s"%s>%s%s</a>%s</li>' % (' class="active"' if on else '', self.link(t), ' aria-current="page"' if on else '', label, icon('down') if sub else '', sub))
            return '<ul>%s</ul>' % ''.join(out)
        if b == 'social':
            return '<div class="social">%s</div>' % ''.join('<a href="%s" target="_blank" rel="noopener" aria-label="%s">%s</a>' % (esc(G[k]), k.title(), icon(k)) for k in ('facebook', 'instagram'))
        if b == 'home_products':
            return self.grid([self.by_slug[s] for s in HOME_PRODUCTS], 'home-grid')
        if b == 'blog_posts':
            return ('<div class="empty"><div><h2>No posts yet</h2><p>New posts will show here. Until then, have a look at rooms with our furniture.</p>'
                    '<a class="btn gold" href="%s">See our rooms</a></div><img src="%s" width="900" height="1023" alt="Lilac corner sofa in a traditional hall"></div>') % (self.link('home') + '#rooms', self.asset('img/gallery-2.webp'))
        if b == 'archive_title':
            return esc(c['title'])
        if b == 'cat_chips':
            return '<ul class="chips">%s</ul>' % ''.join('<li><a href="%s"%s>%s</a></li>' % (self.link(t), ' aria-current="page"' if t.split(':')[-1] == c['key'] else '', esc(l))
                                                            for t, l in [('shop', 'All')] + [('term:product_cat:' + s, l) for s, l in MENU_CATS])
        if b == 'archive_products':
            n, total = c['page'], len(c['items'])
            a = (n - 1) * PER_PAGE
            return '<p class="shop-count">Showing %d to %d of %d pieces</p>%s%s' % (a + 1, min(a + PER_PAGE, total), total, self.grid(c['items'][a:a + PER_PAGE]), self.pager(c))
        if b == 'product_crumb':
            s, l = main_cat(p)
            return '<a href="%s">%s</a>' % (self.link('term:product_cat:' + s), esc(l)) if s else ''
        if b == 'product_gallery':
            if not p['shots']:
                return '<div class="gallery-main"><span class="noimg">%sPhoto on request</span></div>' % icon('wardrobe')
            out = '<button class="gallery-main" type="button" data-zoom><img src="%s" width="1000" height="1000" alt="%s"></button>' % (self.asset(p['shots'][0]), esc(p['name']))
            if len(p['shots']) > 1:
                out += '<div class="thumbs">%s</div>' % ''.join('<button type="button" data-thumb="%s" aria-label="Photo %d"%s><img src="%s" width="92" height="92" alt="" loading="lazy"></button>' % (
                    self.asset(s), i, ' aria-current="true"' if i == 1 else '', self.asset(s)) for i, s in enumerate(p['shots'], 1))
            return out
        if b in ('product_title', 'product_name_attr'):
            return esc(p['name'])
        if b == 'product_short':
            return p['short']
        if b in ('product_price', 'product_cart'):
            return ''
        if b == 'product_whatsapp':
            return esc(WA + quote(G['whatsapp_message'] + 'I would like to know more about: ' + p['name']))
        if b == 'product_save':
            return '<span data-product="%s"><button class="btn line save-btn" type="button" data-toggle="saved" aria-pressed="false">%sSave</button></span>' % (self.data(p), icon('heart'))
        if b == 'product_meta':
            cats = ', '.join('<a href="%s">%s</a>' % (self.link('term:product_cat:' + cat_path(x)), esc(x[-1])) for x in p['cats'])
            tags = ', '.join('<a href="%s">%s</a>' % (self.link('term:product_tag:' + slugify(t)), esc(t)) if slugify(t) in self.tags else esc(t) for t in p['tags'])
            return '<dl class="meta">%s%s</dl>' % ('<dt>Categories</dt><dd>%s</dd>' % cats if cats else '', '<dt>Tags</dt><dd>%s</dd>' % tags if tags else '')
        if b == 'product_description':
            return '<section class="wrap band descr"><h2>About this piece</h2><div class="rich">%s</div></section>' % p['full'] if p['full'] else ''
        if b == 'related':
            key = main_cat(p)[0]
            pool = [x for x in self.products if x is not p and main_cat(x)[0] == key and x['card']]
            i = sum(1 for x in pool if x['name'].lower() < p['name'].lower())
            pick = (pool[i:] + pool[:i])[:4]
            return '<section class="wrap band"><div class="head"><h2>You may also like</h2><i aria-hidden="true"></i></div>%s</section>' % self.grid(pick) if pick else ''
        raise KeyError(b)

    def pager(self, c):
        total, n = math.ceil(len(c['items']) / PER_PAGE), c['page']
        if total < 2:
            return ''
        url = lambda k: self.base + c['path'] + ('' if k == 1 else 'page/%d/' % k) + 'index.html'
        out = []
        for k in range(1, total + 1):
            if k == n:
                out.append('<li><span class="page-numbers current" aria-current="page">%d</span></li>' % k)
            elif k in (1, total) or abs(k - n) < 3:
                out.append('<li><a class="page-numbers" href="%s" aria-label="Page %d">%d</a></li>' % (url(k), k, k))
            elif abs(k - n) == 3:
                out.append('<li><span class="page-numbers">…</span></li>')
        if n < total:
            out.append('<li><a class="page-numbers" href="%s" aria-label="Next page">→</a></li>' % url(n + 1))
        return '<nav class="pages" aria-label="Pages"><ul>%s</ul></nav>' % ''.join(out)

    def page(self, path, tpl, title, desc, image='img/hero-sofa.webp', ctx=None, **c):
        c.update(ctx or {})
        self.base = '../' * path.count('/')
        body = self.render('header', c) + self.render(tpl, c) + self.render('footer', c)
        cfg = json.dumps(dict(wa=G['whatsapp_number'], hello=G['whatsapp_message'], base=self.base, index=self.base + 'assets/js/products.js'))
        write(os.path.join(ROOT, path, 'index.html'), '''<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>%s</title>
<meta name="description" content="%s">
<link rel="canonical" href="%s">
<meta property="og:title" content="%s">
<meta property="og:description" content="%s">
<meta property="og:image" content="%sassets/%s">
<meta name="theme-color" content="#1a1512">
<link rel="icon" href="%sassets/img/favicon.png">
<link rel="preload" href="%sassets/fonts/hanken-grotesk-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="%sassets/css/site.css">
</head>
<body>
%s
<script>window.FURNIQ=%s</script>
<script src="%sassets/js/site.js" defer></script>
</body>
</html>
''' % (esc(title), esc(desc), SITE + path, esc(title), esc(desc), SITE, image, self.base, self.base, self.base, body, cfg, self.base))
        self.pages.append(path)

    def archive(self, path, title, items, key):
        for n in range(1, math.ceil(len(items) / PER_PAGE) + 1):
            self.page(path + ('' if n == 1 else 'page/%d/' % n), 'archive', '%s%s – Furniq Fusion' % (title, '' if n == 1 else ' – Page %d' % n),
                      '%s from Furniq Fusion: %d pieces. Enquire online or on WhatsApp.' % (title, len(items)),
                      ctx=dict(active='shop', title=title, items=items, key=key, page=n, path=path))

    def build(self):
        t = ' – Furniq Fusion'
        self.page('', 'home', 'Furniq Fusion – Furniture', 'Thoughtfully crafted sofas, cots, dining tables, wardrobes, chairs, blinds and glass work that blend comfort, durability, and timeless design.', active='home')
        self.page('about/', 'about', 'About' + t, 'Furniq Fusion brings comfort, style, and functionality into modern homes with crafted furniture.', active='about')
        self.page('blog/', 'blog', 'Blog' + t, 'News and announcements from Furniq Fusion.', active='blog')
        self.page('faq/', 'faq', 'FAQ' + t, 'Answers about Furniq Fusion furniture, customization, delivery, installation, and materials.', active='faq')
        self.page('contact/', 'contact', 'Contact' + t, 'Call, email, or message Furniq Fusion about a piece, a custom size, or delivery.', active='contact')
        self.archive('shop/', 'Shop', self.products, 'shop')
        labels = dict(MENU_CATS)
        for path, (name, items) in self.cats.items():
            self.archive('product-category/%s/' % path, labels.get(path, name), items, path)
        for slug, (name, items) in self.tags.items():
            self.archive('product-tag/%s/' % slug, name[:1].upper() + name[1:], items, 'tag')
        for p in self.products:
            self.page('product/%s/' % p['slug'], 'product', p['name'] + t, plain(p['short'])[:155] or p['name'], image=p['card'] or 'img/hero-sofa.webp', active='shop', product=p)
        index = [dict(name=p['name'], cat=main_cat(p)[1], url='product/%s/index.html' % p['slug'], img='assets/' + p['card'] if p['card'] else '') for p in self.products]
        write(os.path.join(ROOT, 'assets/js/products.js'), 'window.FURNIQ_PRODUCTS=' + json.dumps(index, ensure_ascii=False) + ';\n')


# --------------------------------------------------------- WordPress theme

php = lambda code: '<?php ' + code + ' ?>'
sq = lambda s: "'" + s.replace('\\', '\\\\').replace("'", "\\'") + "'"


class Theme(Target):
    BLOCKS = {
        'phone': "furniq_e( 'phone' );", 'email_footer': "furniq_e( 'email_footer' );", 'hours': "furniq_e( 'hours' );",
        'phone_digits': "echo esc_attr( furniq_phone_href() );", 'address': 'furniq_address();', 'cart_link': 'furniq_cart_link();',
        'logo_url': 'echo esc_url( furniq_logo_url() );', 'whatsapp_url': 'echo esc_url( furniq_whatsapp_url() );',
        'send_label': "esc_html_e( 'Send', 'furniq-fusion' );", 'search_action': "echo esc_url( home_url( '/' ) );",
        'menu': 'furniq_primary_menu();', 'social': 'furniq_social();', 'home_products': 'furniq_home_products();', 'blog_posts': 'furniq_blog_posts();',
        'archive_title': 'echo esc_html( furniq_archive_title() );', 'cat_chips': 'furniq_category_chips();', 'archive_products': 'furniq_archive_products();',
        'product_crumb': 'furniq_product_crumb();', 'product_gallery': 'woocommerce_show_product_images();', 'product_title': 'the_title();',
        'product_name_attr': 'the_title_attribute();', 'product_short': 'furniq_product_short_description();', 'product_price': 'woocommerce_template_single_price();',
        'product_cart': 'furniq_product_cart();', 'product_whatsapp': 'echo esc_url( furniq_product_whatsapp_url() );', 'product_save': 'furniq_product_save();',
        'product_meta': 'furniq_product_meta();', 'product_description': 'furniq_product_description();', 'related': 'furniq_related_products();',
    }

    def field(self, typ, fid, default):
        if fid not in FIELDS:
            label = re.sub(r'^[a-z]+_', '', fid).replace('_', ' ').capitalize()
            FIELDS[fid] = dict(section=self.section, label=label, type=typ, default=default, priority=len(FIELDS) + 1)
        return php('furniq_e( %s );' % sq(fid))

    def link(self, t):
        return php('echo esc_url( furniq_resolve_link( %s ) );' % sq(t))

    def asset(self, p):
        return php('echo FURNIQ_A;') + '/' + p

    def block(self, b, c):
        return '<input type="hidden" name="post_type" value="product">' if b == 'search_hidden' else php(self.BLOCKS[b])

    def build(self):
        gen = os.path.join(THEME, 'parts', 'generated')
        shutil.rmtree(gen, ignore_errors=True)
        for part in ('header', 'footer', 'home', 'about', 'blog', 'faq', 'contact', 'archive', 'product'):
            write(os.path.join(gen, ('' if part in ('header', 'footer') else 'main-') + part + '.php'), self.render(part))
        for fid, label, typ, default in GLOBALS:
            FIELDS[fid] = dict(section='furniq_contact', label=label, type=typ, default=default, priority=len(FIELDS) + 1)
        SECTIONS['furniq_contact'] = dict(panel='Contact & social', title='Contact details & social links', priority=len(SECTIONS) + 1)
        write(os.path.join(THEME, 'inc', 'fields.php'),
              '<?php\n/**\n * Generated by tools/build_site.py, do not edit by hand.\n * Every editable text, image and link with its default.\n */\nreturn '
              + php_export(dict(fields=FIELDS, sections=SECTIONS, icons={k: icon(k) for k in ICONS}, categories=dict(MENU_CATS))) + ';\n')
        out = os.path.join(THEME, 'assets')
        shutil.rmtree(out, ignore_errors=True)
        shutil.copytree(os.path.join(ROOT, 'assets'), out, ignore=shutil.ignore_patterns('products', 'products.js'))
        path = THEME + '.zip'
        with zipfile.ZipFile(path, 'w', zipfile.ZIP_DEFLATED) as z:
            for dp, dirs, files in os.walk(THEME):
                dirs.sort()
                for f in sorted(files):
                    full = os.path.join(dp, f)
                    z.write(full, os.path.relpath(full, os.path.dirname(THEME)))


def php_export(v, ind=0):
    pad = '\t' * ind
    if isinstance(v, dict):
        return 'array(\n' + ''.join('%s\t%s => %s,\n' % (pad, sq(k), php_export(x, ind + 1)) for k, x in v.items()) + pad + ')'
    return str(v) if isinstance(v, int) else sq(v)


if __name__ == '__main__':
    site = Static(load_products())
    site.build()
    Theme().build()
    print('pages:', len(site.pages), 'products:', len(site.products), 'fields:', len(FIELDS))
