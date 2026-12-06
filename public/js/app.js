// Botão de música ambiente: jazz lounge original gerado pelo navegador.
(function () {
  function iniciarBotaoMusica() {
    var botao = document.getElementById('bgmBtn');
    if (!botao || botao.dataset.musicReady === '1') return;
    botao.dataset.musicReady = '1';

    var audioCtx = null, master = null, timer = null, passo = 0;
    var acordes = [
      [261.63, 329.63, 392.00, 493.88],
      [220.00, 261.63, 329.63, 392.00],
      [174.61, 220.00, 261.63, 329.63],
      [196.00, 246.94, 293.66, 369.99]
    ];
    var melodia = [523.25,587.33,659.25,587.33,493.88,440.00,493.88,587.33,
                   523.25,659.25,783.99,659.25,587.33,493.88,440.00,493.88];

    function nota(freq, inicio, duracao, volume, onda) {
      var osc = audioCtx.createOscillator();
      var ganho = audioCtx.createGain();
      osc.type = onda || 'sine';
      osc.frequency.setValueAtTime(freq, inicio);
      ganho.gain.setValueAtTime(0.0001, inicio);
      ganho.gain.exponentialRampToValueAtTime(volume, inicio + 0.08);
      ganho.gain.setValueAtTime(volume, inicio + duracao * 0.65);
      ganho.gain.exponentialRampToValueAtTime(0.0001, inicio + duracao);
      osc.connect(ganho);
      ganho.connect(master);
      osc.start(inicio);
      osc.stop(inicio + duracao + 0.02);
    }

    function tocarTrecho() {
      if (!audioCtx || audioCtx.state !== 'running') return;
      var t = audioCtx.currentTime + 0.03;
      var acorde = acordes[Math.floor(passo / 4) % acordes.length];
      if (passo % 4 === 0) {
        acorde.forEach(function (f, i) { nota(f, t, 2.35, i === 0 ? 0.045 : 0.032, 'sine'); });
      }
      nota(melodia[passo % melodia.length], t, 0.58, 0.065, 'triangle');
      nota(melodia[(passo + 2) % melodia.length] / 2, t, 0.85, 0.025, 'sine');
      passo++;
    }

    function atualizar() {
      var tocando = !!audioCtx && audioCtx.state === 'running';
      botao.textContent = tocando ? 'Ⅱ' : '▶';
      botao.classList.toggle('on', tocando);
      botao.setAttribute('aria-label', tocando ? 'Pausar música ambiente' : 'Tocar música ambiente');
      botao.title = tocando ? 'Pausar música ambiente' : 'Tocar música ambiente';
    }

    botao.addEventListener('click', function (evento) {
      evento.preventDefault();
      var AudioContextAPI = window.AudioContext || window.webkitAudioContext;
      if (!AudioContextAPI) {
        botao.title = 'Áudio não suportado neste navegador';
        return;
      }
      try {
        if (!audioCtx) {
          audioCtx = new AudioContextAPI();
          master = audioCtx.createGain();
          master.gain.value = 0.7;
          master.connect(audioCtx.destination);
        }
        if (audioCtx.state === 'running') {
          audioCtx.suspend().then(atualizar);
          if (timer) { window.clearInterval(timer); timer = null; }
          atualizar();
        } else {
          audioCtx.resume().then(function () {
            tocarTrecho();
            if (!timer) timer = window.setInterval(tocarTrecho, 620);
            atualizar();
          }).catch(function () {
            botao.title = 'Não foi possível iniciar o áudio. Tente clicar novamente.';
          });
        }
      } catch (erro) {
        botao.title = 'Erro ao iniciar música: ' + erro.message;
      }
    });
    atualizar();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciarBotaoMusica);
  } else {
    iniciarBotaoMusica();
  }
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
