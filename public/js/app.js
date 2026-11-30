// Botão de música (play/pause) no canto inferior esquerdo
(function () {
  var a = document.getElementById('bgm'), b = document.getElementById('bgmBtn');
  if (!a || !b) return;
  var KEY = 'utiltec_bgm';
  function ui() { b.textContent = a.paused ? '▶' : '⏸'; b.classList.toggle('on', !a.paused); }
  b.addEventListener('click', function () {
    if (a.paused) { a.play().catch(function () {}); } else { a.pause(); }
  });
  a.addEventListener('play', ui);
  a.addEventListener('pause', ui);
  // Lembra de onde parou ao trocar de página (o navegador pode exigir um novo clique)
  var s = null; try { s = JSON.parse(sessionStorage.getItem(KEY)); } catch (e) {}
  if (s) { a.currentTime = s.t || 0; if (s.p) a.play().catch(function () {}); }
  window.addEventListener('pagehide', function () {
    try { sessionStorage.setItem(KEY, JSON.stringify({ t: a.currentTime, p: !a.paused })); } catch (e) {}
  });
  ui();
})();

// Categorias sem recarregar a página
(function () {
  var cats = document.querySelector('.cats'), box = document.getElementById('items');
  if (!cats || !box || !window.fetch) return;

  function catOf(href) { return new URL(href, location.href).searchParams.get('cat') || ''; }

  function mark(href) {
    var cat = catOf(href), active = null;
    [].forEach.call(cats.querySelectorAll('a'), function (a) {
      var on = catOf(a.href) === cat;
      a.classList.toggle('on', on);
      if (on) active = a;
    });
    // abre as categorias-pai da selecionada
    for (var d = active && active.closest('details'); d; d = d.parentElement.closest('details')) d.open = true;
  }

  function load(href, push) {
    var u = new URL(href, location.href); u.hash = '';
    var f = new URL(u.href); f.searchParams.set('r', 'home/items');
    box.classList.add('loading');
    fetch(f.href, { headers: { 'X-Requested-With': 'fetch' } })
      .then(function (r) { if (!r.ok) throw 0; return r.text(); })
      .then(function (html) {
        box.innerHTML = html;
        box.classList.remove('loading');
        if (push) history.pushState(null, '', u.pathname + u.search + '#categorias');
        if (window.matchMedia('(max-width:700px)').matches) box.scrollIntoView({ behavior: 'smooth', block: 'start' });
      })
      .catch(function () { location.href = href; });   // se falhar, navega do jeito antigo
  }

  cats.addEventListener('click', function (e) {
    var a = e.target.closest('a');
    if (!a || !cats.contains(a) || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
    e.preventDefault();
    mark(a.href);
    load(a.href, true);
  });

  window.addEventListener('popstate', function () { mark(location.href); load(location.href, false); });
})();
