/* B14 Tattoo Studio — JS plano, sin dependencias. */
(function () {
  'use strict';
  var d = document;
  var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, c) { return (c || d).querySelector(s); }
  function $$(s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); }

  /* ---- Menú móvil ---- */
  var burger = $('.burger'), menu = $('#mobile-menu');
  if (burger && menu) {
    var setMenu = function (open) {
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
      menu.hidden = !open;
    };
    burger.addEventListener('click', function () { setMenu(menu.hidden); });
    d.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !menu.hidden) { setMenu(false); burger.focus(); } });
    $$('a', menu).forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
    window.addEventListener('resize', function () { if (window.innerWidth > 860) setMenu(false); });
  }

  /* ---- Hero: rotación con pausa ---- */
  var slides = $$('.hero__slide'), dots = $$('.hero__dot'), pauseBtn = $('#hero-pause');
  if (slides.length > 1) {
    var cur = 0, timer = null, paused = reduce;
    var show = function (n) {
      cur = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('is-active', i === cur); s.setAttribute('aria-hidden', i === cur ? 'false' : 'true'); });
      dots.forEach(function (b, i) { b.classList.toggle('is-active', i === cur); b.setAttribute('aria-current', i === cur ? 'true' : 'false'); });
    };
    var stop = function () { if (timer) { clearInterval(timer); timer = null; } };
    var start = function () { stop(); if (!paused) timer = setInterval(function () { show(cur + 1); }, 5000); };
    dots.forEach(function (b, i) { b.addEventListener('click', function () { show(i); start(); }); });
    var hero = $('.hero');
    hero.addEventListener('mouseenter', stop); hero.addEventListener('mouseleave', start);
    hero.addEventListener('focusin', stop); hero.addEventListener('focusout', start);
    if (pauseBtn) {
      pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
      pauseBtn.addEventListener('click', function () {
        paused = !paused;
        pauseBtn.setAttribute('aria-pressed', paused ? 'true' : 'false');
        pauseBtn.setAttribute('aria-label', paused ? 'Reanudar la rotación de fotos' : 'Pausar la rotación de fotos');
        paused ? stop() : start();
      });
    }
    start();
  }

  /* ---- Carruseles con scroll-snap ---- */
  $$('[data-carousel]').forEach(function (c) {
    var track = $('.carousel__track', c);
    $$('.carousel__btn', c).forEach(function (b) {
      b.addEventListener('click', function () {
        track.scrollBy({ left: track.clientWidth * parseInt(b.getAttribute('data-dir'), 10), behavior: reduce ? 'auto' : 'smooth' });
      });
    });
    track.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight') { track.scrollBy({ left: track.clientWidth, behavior: 'smooth' }); }
      if (e.key === 'ArrowLeft') { track.scrollBy({ left: -track.clientWidth, behavior: 'smooth' }); }
    });
  });

  /* ---- Filtro de artistas por estilo ---- */
  var fbar = $('[data-artist-filter]');
  if (fbar) {
    var cards = $$('#artist-grid .artist'), empty = $('#artist-empty');
    $$('.chip', fbar).forEach(function (chip) {
      chip.addEventListener('click', function () {
        $$('.chip', fbar).forEach(function (c) { var on = c === chip; c.classList.toggle('is-active', on); c.setAttribute('aria-pressed', on ? 'true' : 'false'); });
        var id = chip.getAttribute('data-style'), n = 0;
        cards.forEach(function (card) {
          var ok = id === 'all' || (' ' + card.getAttribute('data-styles') + ' ').indexOf(' ' + id + ' ') > -1;
          card.hidden = !ok; if (ok) n++;
        });
        if (empty) empty.hidden = n > 0;
      });
    });
  }

  /* ---- Formulario: validación en línea accesible ---- */
  $$('[data-b14-form]').forEach(function (form) {
    var msgs = { valueMissing: 'Este campo es obligatorio.', typeMismatch: 'Revisa el formato.', tooShort: 'Es demasiado corto.' };
    function clearErr(field) {
      var f = field.closest('.field') || field.closest('.check');
      if (f) { f.classList.remove('has-error'); var e = $('.field__err', f); if (e) e.remove(); }
      field.removeAttribute('aria-invalid'); field.removeAttribute('aria-describedby');
    }
    function setErr(field, text) {
      clearErr(field);
      var f = field.closest('.field') || field.closest('.check'); if (!f) return;
      var id = (field.id || field.name) + '-err', e = d.createElement('span');
      e.className = 'field__err'; e.id = id; e.textContent = text;
      f.classList.add('has-error'); f.appendChild(e);
      field.setAttribute('aria-invalid', 'true'); field.setAttribute('aria-describedby', id);
    }
    function check(field) {
      var v = field.value.trim();
      if (field.type === 'checkbox') { return field.required && !field.checked ? 'Necesitamos que marques esta casilla.' : ''; }
      if (field.required && !v) return msgs.valueMissing;
      if (field.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) return 'Escribe un correo válido.';
      if (field.type === 'tel' && v && v.replace(/\D/g, '').length < 7) return 'Escribe un número válido, con código de país.';
      return '';
    }
    $$('input,select,textarea', form).forEach(function (f) {
      f.addEventListener('blur', function () { if (f.name === 'b14_web') return; var m = check(f); m ? setErr(f, m) : clearErr(f); });
      f.addEventListener('input', function () { if (f.getAttribute('aria-invalid')) { var m = check(f); if (!m) clearErr(f); } });
    });
    form.addEventListener('submit', function (e) {
      var first = null;
      $$('input,select,textarea', form).forEach(function (f) {
        if (f.type === 'hidden' || f.name === 'b14_web') return;
        var m = check(f); if (m) { setErr(f, m); if (!first) first = f; } else clearErr(f);
      });
      if (first) { e.preventDefault(); first.focus(); }
    });
  });

  /* ---- Avisos tras enviar ---- */
  var note = $('[data-autofocus]');
  if (note) { setTimeout(function () { note.focus({ preventScroll: true }); note.scrollIntoView({ block: 'center' }); }, 60); }

  /* ---- Cookies: Aceptar / Rechazar / Configurar con el mismo peso ---- */
  var banner = $('#cookie-banner'), KEY = 'b14_consent_v1';
  function read() { try { return JSON.parse(localStorage.getItem(KEY)); } catch (e) { return null; } }
  function write(a) { try { localStorage.setItem(KEY, JSON.stringify({ a: a ? 1 : 0, t: Date.now() })); } catch (e) {} }
  function loadAnalytics() {
    if (!window.B14 || !B14.analytics || d.getElementById('b14-analytics')) return;
    var s = d.createElement('script'); s.id = 'b14-analytics'; s.defer = true; s.src = B14.analytics; d.head.appendChild(s);
  }
  function showBanner(show) {
    if (!banner) return;
    banner.hidden = !show; d.body.classList.toggle('has-cookie', show);
    if (show) d.documentElement.style.setProperty('--cookie-h', banner.offsetHeight + 'px');
  }
  if (banner) {
    var st = read();
    if (!st) { showBanner(true); } else if (st.a) { loadAnalytics(); }
    var prefs = $('#cookie-prefs'), save = $('[data-cookie="save"]'), cfg = $('[data-cookie="config"]'), box = $('#cookie-analytics');
    $$('[data-cookie]', banner).forEach(function (b) {
      b.addEventListener('click', function () {
        var k = b.getAttribute('data-cookie');
        if (k === 'accept') { write(true); loadAnalytics(); showBanner(false); }
        else if (k === 'reject') { write(false); showBanner(false); }
        else if (k === 'config') { var open = prefs.hidden; prefs.hidden = !open; save.hidden = !open; cfg.setAttribute('aria-expanded', open ? 'true' : 'false'); showBanner(true); }
        else if (k === 'save') { var on = box.checked; write(on); if (on) loadAnalytics(); showBanner(false); }
      });
    });
    $$('[data-cookie-open]').forEach(function (b) { b.addEventListener('click', function () { showBanner(true); var first = $('[data-cookie="accept"]', banner); if (first) first.focus(); }); });
  }

  /* ---- Hora de Quito (diseño Datalands) ---- */
  var qt = $('[data-quito-time]');
  if (qt && window.Intl) {
    var fmt = new Intl.DateTimeFormat('es-EC', { timeZone: 'America/Guayaquil', hour: '2-digit', minute: '2-digit', hour12: false });
    var tick = function () { qt.textContent = fmt.format(new Date()); };
    tick(); setInterval(tick, 30000);
  }

  /* ---- Aparición suave ---- */
  if (!reduce && 'IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } }); }, { rootMargin: '0px 0px -8% 0px' });
    $$('.card,.step,.value,.gallery__item,.style-row,.faq__item').forEach(function (el) { el.classList.add('rv'); io.observe(el); });
  }
})();
