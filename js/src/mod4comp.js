// Basis-Skript (jede Seite): Menü und Sprachumschalter.

// Neu laden behält die Scroll-Position (Safari springt sonst nach oben).
// Erstes Öffnen startet oben, weil nur bei "reload" wiederhergestellt wird.
(function keepScrollOnReload() {
  var key = 'm4c-scroll:' + location.pathname;
  var nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
  if ('scrollRestoration' in history) history.scrollRestoration = 'manual';
  window.addEventListener('pagehide', function () {
    try { sessionStorage.setItem(key, String(window.scrollY)); } catch (e) {}
  });
  var root = document.documentElement;
  if (!nav || nav.type !== 'reload' || location.hash) return;
  var y = 0;
  try { y = +sessionStorage.getItem(key) || 0; } catch (e) {}
  if (y) window.scrollTo({ top: y, behavior: 'instant' });
  root.classList.remove('m4c-restoring');
})();

// Scrollbalken, der nur beim Scrollen erscheint und kein Layout verschiebt
(function initScrollThumb() {
  var thumb = document.createElement('div');
  var hide;
  thumb.className = 'scroll-thumb';
  thumb.setAttribute('aria-hidden', 'true');
  document.body.appendChild(thumb);

  window.addEventListener('scroll', function () {
    var vh = window.innerHeight;
    var total = document.documentElement.scrollHeight;
    if (total <= vh) return;
    var h = Math.max(40, vh * vh / total);
    thumb.style.height = h + 'px';
    thumb.style.transform = 'translateY(' + (window.scrollY / (total - vh)) * (vh - h) + 'px)';
    thumb.classList.add('is-on');
    clearTimeout(hide);
    hide = setTimeout(function () { thumb.classList.remove('is-on'); }, 800);
  }, { passive: true });
})();

(function initNav() {
  var toggle = document.getElementById('nav-toggle');
  var dropdown = document.getElementById('nav-dropdown');
  if (!toggle || !dropdown) return;

  var backdrop = document.createElement('div');
  backdrop.className = 'nav-backdrop';
  document.body.appendChild(backdrop);

  function setNav(open) {
    toggle.classList.toggle('open', open);
    dropdown.classList.toggle('open', open);
    backdrop.classList.toggle('open', open);
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
  }

  // Die ganze Leiste öffnet/schließt das Menü (auch "MOD4COMP"; Home steht im Menü).
  // Der +-Knopf bleibt das eigentliche Bedienelement für Tastatur und Screenreader.
  var bar = toggle.closest('.nav-bar');
  (bar || toggle).addEventListener('click', function (e) {
    e.preventDefault();
    setNav(!dropdown.classList.contains('open'));
  });
  backdrop.addEventListener('click', function () { setNav(false); });
  dropdown.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && dropdown.classList.contains('open')) { setNav(false); toggle.focus(); }
  });
})();

// Jeder Text steht doppelt im Markup (.lang-en / .lang-de); hier wird nur
// <html data-lang> gesetzt und gemerkt, die Sichtbarkeit regelt das CSS.
(function initLanguageToggle() {
  var KEY = 'm4c-lang';
  var buttons = document.querySelectorAll('.lang-toggle-btn');
  if (!buttons.length) return;

  function apply(lang) {
    document.documentElement.setAttribute('data-lang', lang);
    document.documentElement.setAttribute('lang', lang);
    buttons.forEach(function (b) { b.setAttribute('aria-pressed', b.getAttribute('data-lang') === lang ? 'true' : 'false'); });
  }

  var saved = 'en';
  try { saved = localStorage.getItem(KEY) === 'de' ? 'de' : 'en'; } catch (e) {}
  apply(saved);

  buttons.forEach(function (b) {
    b.addEventListener('click', function () {
      var lang = b.getAttribute('data-lang');
      apply(lang);
      try { localStorage.setItem(KEY, lang); } catch (e) {}
    });
  });
})();
