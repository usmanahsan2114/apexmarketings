/* Apex 3D Motion Engine (2026) — Zero-dependency GPU 3D Tilt, Cursor Spotlight & Magnetic CTAs.
   Respects prefers-reduced-motion and skips touch devices for 100% mobile Core Web Vitals. */
(function () {
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  if (window.matchMedia('(pointer: coarse)').matches) return;

  function init3D() {
    var cards = document.querySelectorAll('.apex-card, .apex-mockup-card, .apex-visual-diagram, .cs-portfolio, .cs-iconbox, .apex-pricing-card');
    cards.forEach(function (card) {
      if (card.dataset.apex3d) return;
      card.dataset.apex3d = '1';
      card.classList.add('apex-3d-card');
      card.addEventListener('mousemove', function (e) {
        var r = card.getBoundingClientRect();
        var x = e.clientX - r.left;
        var y = e.clientY - r.top;
        var rx = ((y / r.height) - 0.5) * -7;
        var ry = ((x / r.width) - 0.5) * 7;
        card.style.setProperty('--mx', x + 'px');
        card.style.setProperty('--my', y + 'px');
        card.style.transform = 'perspective(1000px) rotateX(' + rx.toFixed(2) + 'deg) rotateY(' + ry.toFixed(2) + 'deg) translateY(-4px)';
      });
      card.addEventListener('mouseleave', function () {
        card.style.transform = '';
      });
    });

    var btns = document.querySelectorAll('.cs-btn, a[href*="quote"].cs-btn');
    btns.forEach(function (btn) {
      if (btn.dataset.apexMag) return;
      btn.dataset.apexMag = '1';
      btn.addEventListener('mousemove', function (e) {
        var r = btn.getBoundingClientRect();
        var dx = (e.clientX - (r.left + r.width / 2)) * 0.14;
        var dy = (e.clientY - (r.top + r.height / 2)) * 0.14;
        btn.style.transform = 'translate3d(' + dx.toFixed(1) + 'px,' + dy.toFixed(1) + 'px,0)';
      });
      btn.addEventListener('mouseleave', function () {
        btn.style.transform = '';
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init3D);
  } else {
    init3D();
  }
})();
