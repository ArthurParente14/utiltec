// Recorte de foto do produto + pré-visualização do card (como vai ficar no site)
(function () {
  function $(id) { return document.getElementById(id); }
  var input = $('photo');
  if (!input) return;

  var OUT_W = 800, OUT_H = 600;               // proporção 4:3 (a mesma do card no site)
  var modal = $('cropModal'), stage = $('cropStage'), img = $('cropImg'), zoom = $('cropZoom');
  var recrop = $('recrop'), msg = $('photoMsg'), pvPh = $('pvPh');
  var orig = null, done = null, srcUrl = null;
  var nw = 0, nh = 0, W = 0, H = 0, s = 1, min = 1, x = 0, y = 0;

  /* ---------- pré-visualização do card ---------- */
  function parsePrice(v) {
    v = (v || '').trim();
    if (v.indexOf(',') > -1) v = v.replace(/\./g, '').replace(',', '.');
    var n = parseFloat(v);
    return isNaN(n) ? 0 : n;
  }
  function upd() {
    var cat = $('fCat'), opt = cat.options[cat.selectedIndex];
    $('pvName').textContent = $('fName').value.trim() || 'Nome do produto';
    $('pvCat').textContent = cat.value && opt ? opt.text.replace(/^[—\s]+/, '') : 'Categoria';
    $('pvPrice').textContent = parsePrice($('fPrice').value).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    var st = parseInt($('fStock').value, 10) || 0;
    $('pvStock').textContent = st > 0 ? 'Disponível: ' + st : 'Esgotado';
  }
  ['fName', 'fCat', 'fPrice', 'fStock'].forEach(function (id) {
    $(id).addEventListener('input', upd);
    $(id).addEventListener('change', upd);
  });
  upd();

  function showPreview(url) {
    var im = document.createElement('img');
    im.src = url; im.alt = '';
    pvPh.innerHTML = '';
    pvPh.appendChild(im);
  }

  /* ---------- recorte ---------- */
  function clamp() {
    x = Math.min(0, Math.max(W - nw * s, x));
    y = Math.min(0, Math.max(H - nh * s, y));
  }
  function draw() {
    clamp();
    img.style.transform = 'translate(' + x + 'px,' + y + 'px) scale(' + s + ')';
  }
  function setZoom(ns) {                       // zoom mantendo o centro do recorte
    ns = Math.min(min * 4, Math.max(min, ns));
    var cx = (W / 2 - x) / s, cy = (H / 2 - y) / s;
    s = ns; x = W / 2 - cx * s; y = H / 2 - cy * s;
    zoom.value = s;
    draw();
  }
  function openCrop(file) {
    if (srcUrl) URL.revokeObjectURL(srcUrl);
    srcUrl = URL.createObjectURL(file);
    modal.hidden = false;                      // precisa estar visível para medir o quadro
    img.onload = function () {
      nw = img.naturalWidth; nh = img.naturalHeight;
      W = stage.clientWidth; H = stage.clientHeight;
      min = Math.max(W / nw, H / nh);          // a imagem sempre cobre todo o quadro
      zoom.min = min; zoom.max = min * 4; zoom.step = min / 100;
      s = min; zoom.value = s;
      x = (W - nw * s) / 2; y = (H - nh * s) / 2;
      draw();
    };
    img.src = srcUrl;
  }
  function restore() {                         // volta ao arquivo já confirmado (ou limpa)
    if (done) {
      var dt = new DataTransfer(); dt.items.add(done); input.files = dt.files;
    } else {
      input.value = ''; orig = null; recrop.hidden = true;
      msg.textContent = msg.getAttribute('data-default');
    }
  }

  var drag = null;
  stage.addEventListener('pointerdown', function (e) {
    drag = { px: e.clientX, py: e.clientY, x: x, y: y };
    stage.setPointerCapture(e.pointerId);
    stage.classList.add('grab');
  });
  stage.addEventListener('pointermove', function (e) {
    if (!drag) return;
    x = drag.x + e.clientX - drag.px;
    y = drag.y + e.clientY - drag.py;
    draw();
  });
  ['pointerup', 'pointercancel'].forEach(function (t) {
    stage.addEventListener(t, function () { drag = null; stage.classList.remove('grab'); });
  });
  stage.addEventListener('wheel', function (e) {
    e.preventDefault();
    setZoom(s * (e.deltaY < 0 ? 1.08 : 1 / 1.08));
  }, { passive: false });
  zoom.addEventListener('input', function () { setZoom(parseFloat(zoom.value)); });

  input.addEventListener('change', function () {
    var f = input.files[0];
    if (!f) return;
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) {
      alert('Use uma foto JPG, PNG ou WEBP.');
      restore();
      return;
    }
    orig = f;
    openCrop(f);
  });
  recrop.addEventListener('click', function () { if (orig) openCrop(orig); });

  $('cropCancel').addEventListener('click', function () { modal.hidden = true; restore(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !modal.hidden) { modal.hidden = true; restore(); }
  });

  $('cropOk').addEventListener('click', function () {
    var c = document.createElement('canvas');
    c.width = OUT_W; c.height = OUT_H;
    var g = c.getContext('2d');
    g.fillStyle = '#fff'; g.fillRect(0, 0, OUT_W, OUT_H);   // PNG transparente vira fundo branco
    g.imageSmoothingQuality = 'high';
    g.drawImage(img, -x / s, -y / s, W / s, H / s, 0, 0, OUT_W, OUT_H);
    c.toBlob(function (blob) {
      done = new File([blob], 'produto.jpg', { type: 'image/jpeg' });
      var dt = new DataTransfer(); dt.items.add(done); input.files = dt.files;
      showPreview(URL.createObjectURL(blob));
      modal.hidden = true;
      recrop.hidden = false;
      msg.textContent = '✔ Foto recortada. Clique em SALVAR para enviar.';
    }, 'image/jpeg', 0.9);
  });
})();
