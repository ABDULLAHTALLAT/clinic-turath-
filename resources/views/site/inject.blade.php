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
  if (c.real) {
    document.querySelectorAll('img[src*="logo" i]').forEach(i => {
      const s = document.createElement('strong');
      s.textContent = c.name;
      s.style.cssText = 'font-size:22px;background:#fff;color:#1d2f4a;padding:4px 10px;border-radius:6px';
      i.replaceWith(s);
    });
    if (c.phone) document.querySelectorAll('a[href^="tel:"]').forEach(a => {
      a.href = 'tel:' + c.phone;
      if (/^[\s+()\d.-]+$/.test(a.textContent)) a.textContent = c.phone;
    });
  }
  // صور القوالب في نسخة Envato رمادية (placeholder) فنستبدلها بصور حقيقية
  const pics = @js(array_values(array_column(config('demos.specialties'), 'image')));
  let n = 0;
  const pic = () => 'https://images.unsplash.com/photo-' + pics[n++ % pics.length] + '?w=1200&q=70&auto=format&fit=crop';
  const isBlank = src => new Promise(done => {
    const i = new Image();
    i.onload = () => {
      if (i.width < 200 || i.height < 150) return done(false);
      const v = document.createElement('canvas'); v.width = v.height = 40;
      const x = v.getContext('2d'); x.drawImage(i, 0, 0, 40, 40);
      try {
        const d = x.getImageData(0, 0, 40, 40).data; let g = 0;
        for (let k = 0; k < d.length; k += 4)
          if (d[k+3] > 250 && d[k] > 80 && d[k] < 235 && Math.max(d[k],d[k+1],d[k+2]) - Math.min(d[k],d[k+1],d[k+2]) < 6) g++;
        done(g > 1150);
      } catch { done(false); }
    };
    i.onerror = () => done(false);
    i.src = src;
  });
  const swap = () => document.querySelectorAll('body *:not([data-tm])').forEach(async el => {
    el.dataset.tm = 1;
    if (el.tagName === 'IMG') {
      const src = el.dataset.src || el.getAttribute('data-lazyload') || el.src;
      if (src && await isBlank(src)) { const s = el.getBoundingClientRect(); if (s.height) el.style.height = s.height + 'px'; el.style.objectFit = 'cover'; el.removeAttribute('srcset'); el.src = pic(); }
      return;
    }
    const m = getComputedStyle(el).backgroundImage.match(/url\("?(.*?)"?\)/);
    if (m && await isBlank(m[1])) el.style.backgroundImage = getComputedStyle(el).backgroundImage.replace(m[0], 'url("' + pic() + '")');
  });
  addEventListener('load', () => { swap(); setTimeout(swap, 2500); });
})();
</script>
