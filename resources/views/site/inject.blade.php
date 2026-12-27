<script>
(() => {
  const c = @js($clinic);
  document.addEventListener('click', e => {
    const a = e.target.closest('a[href^="#"]');
    if (!a) return;
    e.preventDefault();
    const h = a.getAttribute('href');
    if (h.length > 1) document.getElementById(h.slice(1))?.scrollIntoView();
  });
  document.querySelectorAll('a').forEach(a => {
    if (/appoint|book/i.test(a.textContent)) a.setAttribute('href', '#tm-book');
  });
  // لوجو Turath Med مكان لوجو القالب، وحقوق النشر، وألوان القالب للفورم
  const logo = @js(asset('images/turath-med.png')), light = @js(asset('images/turath-med-light.png'));
  const rgb = v => (v.match(/[\d.]+/g) || []).map(Number);
  const isDark = el => {
    for (; el; el = el.parentElement) {
      const [r, g, b, a = 1] = rgb(getComputedStyle(el).backgroundColor);
      if (a > .5) return r * .3 + g * .6 + b * .1 < 130;
    }
    return false;
  };
  const brand = () => {
    document.querySelectorAll('a.logo, .navbar-brand').forEach(el => {
      if (el.querySelector('img')) return;
      const i = new Image();
      i.alt = 'Turath Med'; i.dataset.tm = 1; i.src = isDark(el) ? light : logo;
      i.style.cssText = 'height:44px;width:auto;max-width:200px';
      el.replaceChildren(i);
    });
    document.querySelectorAll('img').forEach(i => {
      const src = i.getAttribute('src') || '';
      if (i.dataset.tm || !/logo/i.test(src + ' ' + i.className + ' ' + (i.closest('[class*="logo" i]')?.className || ''))) return;
      if (/client|partner|brand-|sponsor|insur/i.test(src + ' ' + (i.closest('[class]')?.className || '')) && !i.closest('header, nav, footer')) return;
      i.dataset.tm = 1;
      const h = i.getBoundingClientRect().height;
      i.removeAttribute('srcset');
      i.src = isDark(i) ? light : logo;
      i.style.cssText += ';width:auto;height:' + Math.min(Math.max(h, 34), 56) + 'px;max-width:200px;object-fit:contain';
    });
  };
  addEventListener('load', () => {
    brand(); setTimeout(brand, 1500);
    const line = '© ' + new Date().getFullYear() + ' Turath Med. All rights reserved.';
    document.querySelectorAll('footer *, [class*="copy" i], [class*="footer" i] *').forEach(el => {
      if (el.closest('#tm-book, #tm-copy') || !/©|copyright|all rights reserved/i.test(el.textContent)) return;
      if ([...el.children].some(c => /©|copyright|all rights reserved/i.test(c.textContent))) return;
      el.textContent = line;
    });
    const btn = [...document.querySelectorAll('[class*="btn" i], [class*="button" i]')].find(b => {
      const [r, g, bl, a = 1] = rgb(getComputedStyle(b).backgroundColor);
      return a > .8 && Math.max(r, g, bl) - Math.min(r, g, bl) > 40;
    });
    const box = document.getElementById('tm-book');
    if (btn && box) box.style.setProperty('--tm', getComputedStyle(btn).backgroundColor);
  });
  // صور القوالب الأصلية مربعات رمادية: نستبدلها بصور طبية، ونستخدم فقط الصور التي تُحمّل فعلاً
  const ids = @js(array_values(array_column(config('demos.specialties'), 'image')));
  const load = src => new Promise(ok => { const i = new Image(); i.onload = () => ok(i); i.onerror = () => ok(null); i.src = src; });
  const ready = Promise.all(ids.map(id => load('https://images.unsplash.com/photo-' + id + '?w=1200&q=70&auto=format&fit=crop')))
    .then(list => list.filter(Boolean).map(i => i.src));
  const seen = {};
  const isBlank = src => seen[src] ??= load(src).then(i => {
    if (!i || i.width < 200 || i.height < 150) return false;
    const v = document.createElement('canvas'); v.width = v.height = 40;
    const x = v.getContext('2d'); x.drawImage(i, 0, 0, 40, 40);
    try {
      const d = x.getImageData(0, 0, 40, 40).data; let g = 0;
      for (let k = 0; k < d.length; k += 4)
        if (d[k+3] > 250 && d[k] > 55 && d[k] < 235 && Math.max(d[k], d[k+1], d[k+2]) - Math.min(d[k], d[k+1], d[k+2]) < 6) g++;
      return g > 1150;
    } catch { return false; }
  });
  let n = 0;
  const swap = async () => {
    const pics = await ready;
    if (!pics.length) return;
    document.querySelectorAll('body *').forEach(async el => {
      if (el.closest('#tm-book')) return;
      if (el.tagName === 'IMG') {
        const src = el.getAttribute('data-lazyload') || el.dataset.src || el.src;
        if (src && !pics.includes(src) && await isBlank(src)) {
          const h = el.getBoundingClientRect().height;
          if (h) el.style.height = h + 'px';
          el.style.objectFit = 'cover';
          el.removeAttribute('srcset');
          const p = pics[n++ % pics.length];
          el.src = p;
          if (el.dataset.src) el.dataset.src = p;
          if (el.hasAttribute('data-lazyload')) el.setAttribute('data-lazyload', p);
        }
        return;
      }
      const bg = getComputedStyle(el).backgroundImage, m = bg.match(/url\("?(.*?)"?\)/);
      if (m && !pics.includes(m[1]) && await isBlank(m[1])) el.style.setProperty('background-image', bg.replace(m[0], 'url("' + pics[n++ % pics.length] + '")'), 'important');
    });
  };
  addEventListener('load', () => { swap(); [2000, 6000].forEach(ms => setTimeout(swap, ms)); });
})();
</script>
