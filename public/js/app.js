// Música ambiente original estilo elevador: jazz/lounge suave sintetizado no navegador.
(function () {
  var b = document.getElementById('bgmBtn');
  if (!b) return;
  var ctx = null, master = null, loop = null, step = 0;
  var chords = [
    [261.63, 329.63, 392.00, 493.88],
    [220.00, 261.63, 329.63, 392.00],
    [174.61, 220.00, 261.63, 329.63],
    [196.00, 246.94, 293.66, 369.99]
  ];
  var melody = [523.25,587.33,659.25,587.33,493.88,440.00,493.88,587.33,523.25,659.25,783.99,659.25,587.33,493.88,440.00,493.88];
  function tone(freq, start, duration, volume, type) {
    var osc = ctx.createOscillator(), gain = ctx.createGain();
    osc.type = type || 'sine'; osc.frequency.setValueAtTime(freq, start);
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(volume, start + 0.12);
    gain.gain.setValueAtTime(volume, start + Math.max(0.13, duration - 0.18));
    gain.gain.exponentialRampToValueAtTime(0.0001, start + duration);
    osc.connect(gain); gain.connect(master); osc.start(start); osc.stop(start + duration + 0.03);
  }
  function phrase() {
    if (!ctx || ctx.state !== 'running') return;
    var now = ctx.currentTime + 0.05, chord = chords[Math.floor(step / 4) % chords.length];
    if (step % 4 === 0) chord.forEach(function (f, i) { tone(f, now, 2.0, i === 0 ? 0.035 : 0.022, 'sine'); });
    tone(melody[step % melody.length], now + 0.03, 0.72, 0.045, 'triangle');
    if (step % 2 === 1) tone(chord[2] * 2, now + 0.05, 0.38, 0.012, 'sine');
    step++;
  }
  function update() {
    var playing = ctx && ctx.state === 'running';
    b.textContent = playing ? '⏸' : '▶';
    b.classList.toggle('on', !!playing);
    b.setAttribute('aria-label', playing ? 'Pausar música ambiente' : 'Tocar música ambiente');
  }
  b.addEventListener('click', function () {
    var Audio = window.AudioContext || window.webkitAudioContext;
    if (!Audio) { b.title = 'Seu navegador não suporta áudio'; return; }
    if (!ctx) { ctx = new Audio(); master = ctx.createGain(); master.gain.value = 0.55; master.connect(ctx.destination); }
    if (ctx.state === 'running') {
      ctx.suspend().then(update);
      if (loop) { clearInterval(loop); loop = null; }
    } else {
      ctx.resume().then(function () { phrase(); if (!loop) loop = setInterval(phrase, 650); update(); });
    }
  });
  update();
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
