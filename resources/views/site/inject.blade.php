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
})();
</script>
