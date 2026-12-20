/* SAFFRON TABLE - motion layer (vanilla JS, no dependencies).
   Adds: scroll progress bar, scroll reveal, 3D tilt cards, 3D hero plates,
   falling petals and a cart-count bump. Skipped entirely for reduced-motion visitors. */
(function () {
  'use strict';
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var fine = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };

  /* base URL of /assets, taken from this page's own stylesheet link */
  var link = document.querySelector('link[href*="saffron-fx.css"]');
  var base = link ? link.href.replace(/saffron-fx\.css.*$/, '') : '/assets/';

  /* ---------- scroll progress ---------- */
  var bar = document.createElement('div');
  bar.className = 'fx-progress';
  bar.setAttribute('aria-hidden', 'true');
  document.body.appendChild(bar);
  var ticking = false;
  function onScroll() {
    if (ticking) return;
    ticking = true;
    requestAnimationFrame(function () {
      var h = document.documentElement.scrollHeight - window.innerHeight;
      bar.style.transform = 'scaleX(' + (h > 0 ? Math.min(1, window.scrollY / h) : 0) + ')';
      ticking = false;
    });
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  if (reduce) return; /* everything below is motion */

  /* ---------- scroll reveal ---------- */
  var revealSel = [
    '.hm-story > *', '.hm-h2', '.hm-dish', '.hm-loc .hm-grid3 > div', '.hm-banner',
    '.hm-grid4i > div', '.hm-appgrid > *', '.hm-faq > *', '.menu-intro', '.menu-item',
    '.s-copy', '.s-slider', '.s-item', '.ct-page > *', '.wrap > *'
  ].join(',');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { e.target.classList.add('fx-in'); io.unobserve(e.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -6% 0px' });
    $$(revealSel).forEach(function (el) {
      var sib = el.parentNode ? Array.prototype.indexOf.call(el.parentNode.children, el) : 0;
      el.style.setProperty('--d', Math.min(sib, 7));
      el.classList.add('fx-reveal');
      io.observe(el);
    });
  }

  /* ---------- 3D tilt ---------- */
  if (fine) {
    var tiltSel = '.hm-dish,.hm-loc .hm-grid3 > div,.menu-item,.s-item,.hm-banner,.hm-appimg,.hm-story .hm-img,.s-slider';
    $$(tiltSel).forEach(function (el) {
      el.classList.add('fx-tilt');
      var g = document.createElement('span');
      g.className = 'fx-glare';
      el.appendChild(g);
      var raf = 0;
      el.addEventListener('pointermove', function (ev) {
        var r = el.getBoundingClientRect();
        var px = (ev.clientX - r.left) / r.width, py = (ev.clientY - r.top) / r.height;
        if (raf) cancelAnimationFrame(raf);
        raf = requestAnimationFrame(function () {
          el.classList.add('fx-live');
          el.style.setProperty('--ry', ((px - 0.5) * 14).toFixed(2) + 'deg');
          el.style.setProperty('--rx', ((0.5 - py) * 12).toFixed(2) + 'deg');
          el.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
          el.style.setProperty('--my', (py * 100).toFixed(1) + '%');
        });
      });
      el.addEventListener('pointerleave', function () {
        if (raf) cancelAnimationFrame(raf);
        el.classList.remove('fx-live');
        el.style.setProperty('--rx', '0deg');
        el.style.setProperty('--ry', '0deg');
      });
    });
  }

  /* ---------- hero: 3D plates + petals (only on the demo slides) ---------- */
  var slider = document.querySelector('.cms-slider');
  if (slider) {
    var demo = $$('.cms-slide img', slider).some(function (i) { return /assets\/img\/slide-\d/.test(i.getAttribute('src') || ''); });
    var petals = document.createElement('div');
    petals.className = 'fx-petals';
    petals.setAttribute('aria-hidden', 'true');
    for (var i = 0; i < 14; i++) {
      var p = document.createElement('span');
      p.className = 'fx-petal';
      p.style.left = (Math.random() * 100).toFixed(1) + '%';
      p.style.setProperty('--t', (9 + Math.random() * 8).toFixed(1) + 's');
      p.style.setProperty('--dl', (-Math.random() * 14).toFixed(1) + 's');
      p.style.setProperty('--sw', (20 + Math.random() * 70).toFixed(0) + 'px');
      p.style.width = (9 + Math.random() * 10).toFixed(0) + 'px';
      p.style.height = (14 + Math.random() * 14).toFixed(0) + 'px';
      petals.appendChild(p);
    }
    slider.appendChild(petals);

    if (demo) {
      var sets = [['arabia', 'kebab', 'soup'], ['karahi', 'handi', 'desi'], ['pasta', 'fish', 'chicken']];
      var wrap = document.createElement('div');
      wrap.className = 'fx-hero3d';
      wrap.setAttribute('aria-hidden', 'true');
      wrap.innerHTML = '<div class="fx-stage"><div class="fx-ring"></div><div class="fx-orbit">' +
        '<div class="fx-plate p1"></div><div class="fx-plate p2"></div><div class="fx-plate p3"></div></div></div>';
      slider.appendChild(wrap);
      var stage = wrap.querySelector('.fx-stage');
      var plates = $$('.fx-plate', wrap);
      var cur = -1;
      function setSet() {
        var slides = $$('.cms-slide', slider);
        var idx = Math.max(0, slides.findIndex(function (s) { return s.classList.contains('on'); }));
        if (idx === cur) return;
        cur = idx;
        var set = sets[idx % sets.length];
        stage.classList.remove('fx-swap');
        void stage.offsetWidth;
        plates.forEach(function (pl, k) { pl.style.backgroundImage = 'url(' + base + 'img/food/' + set[k] + '.jpg)'; });
        stage.classList.add('fx-swap');
      }
      setSet();
      new MutationObserver(setSet).observe(slider, { subtree: true, attributes: true, attributeFilter: ['class'] });
      if (fine) {
        slider.addEventListener('pointermove', function (ev) {
          var r = slider.getBoundingClientRect();
          var px = (ev.clientX - r.left) / r.width - 0.5, py = (ev.clientY - r.top) / r.height - 0.5;
          stage.style.setProperty('--rx', (56 + py * -10).toFixed(1) + 'deg');
          stage.style.setProperty('--rz', (-14 + px * 18).toFixed(1) + 'deg');
        });
      }
    }
  }

  /* ---------- cart count bump ---------- */
  ['.cartl b', '#scount'].forEach(function (sel) {
    var el = document.querySelector(sel);
    if (!el || !window.MutationObserver) return;
    new MutationObserver(function () {
      el.classList.remove('fx-bump'); void el.offsetWidth; el.classList.add('fx-bump');
    }).observe(el, { childList: true, characterData: true, subtree: true });
  });
})();
