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
})();
</script>
