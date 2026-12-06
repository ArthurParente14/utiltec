<div class="wrap">
  <div class="band"><h2>Destaques</h2></div>
  <div class="cards">
    <?php foreach ($featured as $p) product_card($p); ?>
    <?php if (!$featured): ?><p class="empty">Nenhum destaque cadastrado ainda.</p><?php endif; ?>
  </div>
  <div class="band" id="categorias"><h2>Categorias</h2></div>
  <div class="shop">
    <nav class="cats">
      <a class="all <?= $current ? '' : 'on' ?>" href="<?= e(url('home')) ?>#categorias">Todos os produtos</a>
      <?php render_tree($tree, $openIds, $current['id'] ?? 0); ?>
    </nav>
    <div class="items" id="items"><?php require APP . '/views/home/_items.php'; ?></div>
  </div>
  <?php
    $mapQuery = ADDRESS . ', Bambuí, MG, Brasil';
    $mapUrl = MAPS_EMBED ?: ('https://maps.google.com/maps?q=' . rawurlencode($mapQuery) . '&output=embed');
  ?>
  <iframe class="map" src="<?= e($mapUrl) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Localização da loja" allowfullscreen></iframe>
  <div class="contact" id="contato">
    <h2>Contato →</h2><p>Dúvidas, encomendas ou atacado? Fale com a gente.</p>
    <a class="wa" href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" rel="noopener">💬 Chamar no WhatsApp</a>
  </div>
</div>
