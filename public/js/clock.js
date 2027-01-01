/* ساعة مدورة لاختيار الموعد. slots = [{t:'09:30', free:true}] */
window.TmClock = function (box, slots, onPick, L) {
  L = Object.assign({ am: 'صباحاً', pm: 'مساءً', pick: 'اختر الساعة', none: 'لا توجد مواعيد متاحة في هذا اليوم' }, L || {});
  box.classList.add('tmc'); box.dir = 'ltr';
  const free = slots.filter(s => s.free);
  if (!free.length) { box.innerHTML = '<p class="tmc-none"></p>'; box.firstChild.textContent = L.none; return; }
  const hour = s => +s.t.slice(0, 2), half = s => hour(s) < 12 ? 'am' : 'pm';
  let ap = half(free[0]), h = null, chosen = null;
  const el = (tag, cls, text) => { const e = document.createElement(tag); if (cls) e.className = cls; if (text != null) e.textContent = text; if (tag === 'button') e.type = 'button'; return e; };
  function draw() {
    box.replaceChildren();
    const tabs = el('div', 'tmc-ap');
    ['am', 'pm'].forEach(k => { const b = el('button', k === ap ? 'on' : '', L[k]); b.disabled = !free.some(s => half(s) === k); b.onclick = () => { ap = k; h = null; draw(); }; tabs.append(b); });
    const face = el('div', 'tmc-face');
    const hourHand = el('i', 'tmc-hh'), minHand = el('i', 'tmc-mh');
    if (h !== null) {
      const m = chosen && hour({ t: chosen }) === h ? +chosen.slice(3) : 0;
      hourHand.style.transform = 'rotate(' + ((h % 12) * 30 + m / 2) + 'deg)';
      minHand.style.transform = 'rotate(' + (m * 6) + 'deg)';
    }
    face.append(hourHand, minHand, el('i', 'tmc-dot'));
    for (let n = 1; n <= 12; n++) {
      const real = (n % 12) + (ap === 'pm' ? 12 : 0), b = el('button', 'tmc-n' + (real === h ? ' on' : ''), n);
      const a = n * Math.PI / 6;
      b.style.left = (50 + 40 * Math.sin(a)) + '%'; b.style.top = (50 - 40 * Math.cos(a)) + '%';
      b.disabled = !free.some(s => hour(s) === real);
      b.onclick = () => { h = real; draw(); };
      face.append(b);
    }
    const mins = el('div', 'tmc-mins');
    if (h === null) mins.append(el('span', '', L.pick));
    else slots.filter(s => hour(s) === h).forEach(s => {
      const b = el('button', s.t === chosen ? 'on' : '', ((h % 12) || 12) + ':' + s.t.slice(3));
      b.disabled = !s.free;
      b.onclick = () => { chosen = s.t; onPick(s.t); draw(); };
      mins.append(b);
    });
    box.append(tabs, face, mins);
  }
  draw();
};
