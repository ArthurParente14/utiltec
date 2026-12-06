<?php $imgUrl = !empty($p['image']) ? product_image_src($p['image']) : ''; ?>
<div class="pform">
  <div class="box wide">
    <h2><?= $p ? 'Editar produto' : 'Novo produto' ?></h2>
    <form method="post" action="<?= url('admin/product/save') ?>" enctype="multipart/form-data">
      <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)($p['id'] ?? 0) ?>">
      <label>Nome<input id="fName" name="name" value="<?= e($p['name'] ?? '') ?>" required></label>
      <label>Categoria
        <select id="fCat" name="category_id" required>
          <option value="">Escolha...</option>
          <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>" <?= ($p['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= e($c['label']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <div class="two">
        <label>Preço (R$)<input id="fPrice" name="price" inputmode="decimal" placeholder="12,90" value="<?= isset($p['price']) ? number_format($p['price'], 2, ',', '') : '' ?>" required></label>
        <label>Quantidade disponível<input id="fStock" type="number" min="0" name="stock" value="<?= (int)($p['stock'] ?? 0) ?>" required></label>
      </div>
      <span class="lbl">Foto do produto</span>
      <input type="file" id="photo" name="image" accept="image/jpeg,image/png,image/webp" hidden>
      <div class="photo-actions">
        <label for="photo" class="btn sm">📷 Escolher foto</label>
        <button type="button" class="btn sm" id="recrop" hidden>✂️ Ajustar corte</button>
        <small id="photoMsg" data-default="<?= e($imgUrl ? 'Foto atual mantida. Escolha outra para trocar.' : 'JPG, PNG ou WEBP. Você vai poder recortar antes de salvar.') ?>"><?= e($imgUrl ? 'Foto atual mantida. Escolha outra para trocar.' : 'JPG, PNG ou WEBP. Você vai poder recortar antes de salvar.') ?></small>
      </div>
      <label class="chk"><input type="checkbox" name="featured" <?= !empty($p['featured']) ? 'checked' : '' ?>> Mostrar em Destaques na página inicial</label>
      <label class="chk"><input type="checkbox" name="active" <?= !isset($p) || $p['active'] ? 'checked' : '' ?>> Produto visível no site</label>
      <button class="btn">SALVAR</button> <a class="btn sm" href="<?= url('admin') ?>">Cancelar</a>
    </form>
  </div>
  <aside class="pv">
    <p class="pv-t">Como vai ficar no site</p>
    <div class="card">
      <div class="ph" id="pvPh"><?= $imgUrl ? '<img src="' . e($imgUrl) . '" alt="">' : '<span>📦</span>' ?></div>
      <small id="pvCat">Categoria</small><h3 id="pvName">Nome do produto</h3>
      <div class="price" id="pvPrice">R$ 0,00</div><div class="stock" id="pvStock"></div><span class="buy">COMPRAR</span>
    </div>
  </aside>
</div>
<div class="crop-modal" id="cropModal" hidden>
  <div class="crop-box">
    <h3>Recortar foto</h3><p class="crop-help">Arraste a imagem para posicionar e use o controle para aproximar. A área mostrada é a que aparece no card do site.</p>
    <div class="crop-stage" id="cropStage"><img id="cropImg" alt="" draggable="false"></div>
    <input type="range" id="cropZoom" min="1" max="4" step="0.01" value="1" aria-label="Zoom">
    <div class="crop-actions"><button type="button" class="btn sm" id="cropCancel">Cancelar</button><button type="button" class="btn" id="cropOk">Confirmar recorte</button></div>
  </div>
</div>
