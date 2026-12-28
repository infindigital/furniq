/* Furniq Fusion: header, hero photos, saved / enquiry lists, enquiry form, search. No dependencies. */
(function () {
  'use strict';
  var cfg = window.FURNIQ || {}, d = document;
  var $ = function (s, r) { return (r || d).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || d).querySelectorAll(s)); };
  function el(tag, attrs, text) { var e = d.createElement(tag); for (var k in attrs || {}) e.setAttribute(k, attrs[k]); if (text) e.textContent = text; return e; }

  /* menu */
  var nav = $('#nav'), burger = $('.burger');
  function menu(open) { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); d.body.style.overflow = open ? 'hidden' : ''; }
  if (burger) {
    burger.addEventListener('click', function () { menu(!nav.classList.contains('open')); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); burger.focus(); } });
    matchMedia('(min-width:921px)').addEventListener('change', function () { menu(false); });
  }

  /* hero photos */
  var slides = $$('[data-slides] img'), dots = $$('.dots button'), at = 0, timer;
  function go(n) {
    at = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.loading = 'eager'; s.classList.toggle('on', i === at); });
    dots.forEach(function (b, i) { if (i === at) b.setAttribute('aria-current', 'true'); else b.removeAttribute('aria-current'); });
  }
  if (slides.length > 1) {
    dots.forEach(function (b, i) { b.addEventListener('click', function () { clearInterval(timer); go(i); }); });
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) timer = setInterval(function () { if (!d.hidden) go(at + 1); }, 6500);
  }

  /* saved pieces and enquiry list, kept in this browser */
  function load(k) { try { return JSON.parse(localStorage.getItem('furniq-' + k)) || []; } catch (e) { return []; } }
  var lists = { saved: load('saved'), enquiry: load('enquiry') }, shown = 'saved';
  function has(k, id) { return lists[k].some(function (p) { return p.id === id; }); }
  function info(node) { return JSON.parse(node.closest('[data-product]').getAttribute('data-product')); }
  function toggle(k, p) {
    lists[k] = has(k, p.id) ? lists[k].filter(function (x) { return x.id !== p.id; }) : lists[k].concat(p);
    try { localStorage.setItem('furniq-' + k, JSON.stringify(lists[k])); } catch (e) { /* private mode */ }
    sync();
  }
  function sync() {
    ['saved', 'enquiry'].forEach(function (k) {
      $$('[data-count=' + k + ']').forEach(function (c) { c.textContent = lists[k].length; c.hidden = !lists[k].length; });
      $$('[data-toggle=' + k + ']').forEach(function (b) { b.setAttribute('aria-pressed', has(k, info(b).id)); });
    });
  }
  function names() { return lists[shown].map(function (p) { return p.name; }); }
  function wa(text) { return 'https://api.whatsapp.com/send?phone=' + cfg.wa + '&text=' + encodeURIComponent(text); }
  function thumb(p) { return p.img ? el('img', { src: p.img, alt: '', width: 64, height: 64 }) : el('span', { 'class': 'ph' }); }
  function draw() {
    var box = $('#list'), ul = $('.drawer-list', box), items = lists[shown];
    $('#list-title').textContent = shown === 'saved' ? 'Saved pieces' : 'Enquiry list';
    ul.textContent = '';
    items.forEach(function (p) {
      var li = el('li'), rm = el('button', { type: 'button', 'class': 'tool', 'aria-label': 'Remove ' + p.name });
      rm.innerHTML = $('[data-close]', box).innerHTML;
      rm.addEventListener('click', function () { toggle(shown, p); draw(); $('[data-close]', box).focus(); });
      li.append(thumb(p), el('a', { href: p.url }, p.name), rm); ul.append(li);
    });
    $('.drawer-empty', box).textContent = items.length ? '' : shown === 'saved' ? 'Nothing saved yet. Tap the heart on a piece to keep it here.' : 'Your list is empty. Tap the gold button on a piece to add it.';
    $('[data-enquire-list]', box).hidden = $('[data-wa-list]', box).hidden = !items.length;
    $('[data-wa-list]', box).href = wa((cfg.hello || '') + 'I would like to know more about: ' + names().join(', '));
  }
  sync();
  addEventListener('storage', function () { lists = { saved: load('saved'), enquiry: load('enquiry') }; sync(); });

  /* clicks */
  function enquire(name) { $('[data-product-field]').value = name; $('#enquire').showModal(); }
  d.addEventListener('click', function (e) {
    var t = e.target.closest('[data-toggle],[data-open],[data-close],[data-enquire],[data-enquire-list],[data-zoom],[data-thumb]');
    if (e.target.tagName === 'DIALOG') {
      var r = e.target.getBoundingClientRect();
      if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) e.target.close();
    }
    if (!t) return;
    var s = t.dataset;
    if ('toggle' in s) toggle(s.toggle, info(t));
    else if ('close' in s) t.closest('dialog').close();
    else if (s.open === 'search') { menu(false); $('#search').showModal(); $('#search input[type=search]').focus(); }
    else if (s.open) { menu(false); shown = s.open; draw(); $('#list').showModal(); }
    else if ('enquire' in s) enquire(s.enquire);
    else if ('enquireList' in s) { $('#list').close(); enquire(names().join(', ')); }
    else if ('thumb' in s) {
      $('.gallery-main img').src = s.thumb;
      $$('[data-thumb]').forEach(function (b) { b.removeAttribute('aria-current'); }); t.setAttribute('aria-current', 'true');
    }
    else if ('zoom' in s) {
      var img = $('img', t), box = el('dialog', { 'class': 'zoom', 'aria-label': img.alt || 'Photo' }), x = el('button', { type: 'button', 'class': 'tool', 'data-close': '', 'aria-label': 'Close photo' });
      x.innerHTML = $('#list [data-close]').innerHTML;
      box.append(el('img', { src: img.currentSrc || img.src, alt: img.alt }), x); d.body.append(box);
      box.addEventListener('close', function () { box.remove(); }); box.showModal();
    }
  });

  /* forms: WordPress saves and emails them, the static copy opens a filled-in WhatsApp chat */
  $$('[data-form]').forEach(function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      var note = $('.form-note', f), btn = $('[type=submit]', f), data = new FormData(f);
      function say(t, bad) { note.textContent = t; note.classList.toggle('bad', !!bad); }
      if (!cfg.ajax) {
        var lines = $$('label', f).map(function (l) { var i = $('input,textarea', l); return i.value.trim() ? l.firstChild.textContent.trim() + ': ' + i.value.trim() : ''; }).filter(Boolean);
        window.open(wa((cfg.hello || '') + '\n' + lines.join('\n')), '_blank', 'noopener');
        say('WhatsApp opens with your message filled in. Press send there to reach us.');
        return;
      }
      data.append('action', 'elementor_pro_forms_send_form'); data.append('referrer', location.href);
      btn.disabled = true; say('Sending your message');
      fetch(cfg.ajax, { method: 'POST', body: data, credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (r) {
        say(r.data && r.data.message || (r.success ? 'Thank you. Your message was sent.' : 'Your message was not sent.'), !r.success);
        if (r.success) {
          d.dispatchEvent(new CustomEvent('furniq:sent', { detail: { form: f.dataset.form, product: data.get('form_fields[field_a0eac2e]') || '' } }));
          f.reset();
        }
      }).catch(function () { say('Your message was not sent. Check your connection, or call us.', true); }).then(function () { btn.disabled = false; });
    });
  });

  /* search */
  var q = $('#search input[type=search]'), out = $('.search-results'), all;
  function show(list, term) {
    out.textContent = '';
    if (!term) return;
    list.forEach(function (p) {
      var li = el('li'), a = el('a', { href: p.url }), s = el('span', {}, p.name);
      if (p.cat) s.append(el('small', {}, p.cat));
      a.append(thumb(p), s); li.append(a); out.append(li);
    });
    if (!list.length) { var li = el('li'); li.append(el('p', {}, 'No pieces match “' + term + '”. Try sofa, cot, or dining.')); out.append(li); }
  }
  function find() {
    var term = q.value.trim(), words = term.toLowerCase().split(/\s+/);
    show(all.filter(function (p) { var h = (p.name + ' ' + p.cat).toLowerCase(); return words.every(function (w) { return h.indexOf(w) > -1; }); }).slice(0, 7).map(function (p) {
      return { name: p.name, cat: p.cat, url: cfg.base + p.url, img: p.img && cfg.base + p.img };
    }), term);
  }
  if (q && cfg.index) {
    q.form.addEventListener('submit', function (e) { e.preventDefault(); var a = $('a', out); if (a) location.href = a.href; });
    q.addEventListener('input', function () {
      if (all) return find();
      if ($('#idx')) return;
      var s = el('script', { id: 'idx', src: cfg.index }); s.onload = function () { all = window.FURNIQ_PRODUCTS; find(); }; d.head.append(s);
    });
  }
})();
