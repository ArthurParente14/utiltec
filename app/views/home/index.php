<div class="wrap storefront">
  <section class="hero">
    <div class="hero-copy">
      <span class="eyebrow"><i></i> UTIL'TEC · TECNOLOGIA E PRATICIDADE</span>
      <h1>Tecnologia que<br><em>facilita</em> sua rotina.</h1>
      <p>Encontre acessórios e produtos essenciais para conectar você ao que importa.</p>
      <div class="hero-actions">
        <a class="hero-cta" href="#categorias">Explorar produtos <span>→</span></a>
        <a class="hero-link" href="#contato">Fale com a loja</a>
      </div>
      <div class="hero-note"><span>✦</span> Praticidade, qualidade e atendimento próximo.</div>
    </div>
    <div class="hero-art" aria-hidden="true">
      <div class="art-orbit orbit-one"></div><div class="art-orbit orbit-two"></div>
      <div class="art-glow"></div>
      <div class="art-card card-back"><span>TECNOLOGIA</span><b>01</b></div>
      <div class="art-card card-front"><span class="art-symbol">U</span><b>ÚTIL'TEC</b><small>Conectando sua rotina</small></div>
      <div class="art-chip chip-top">DESDE AQUI, MAIS FÁCIL</div>
      <div class="art-chip chip-bottom">● INOVAÇÃO NO DIA A DIA</div>
    </div>
  </section>
  <div class="trust-strip">
    <div><b>01</b><span>Produtos selecionados</span></div>
    <div><b>02</b><span>Atendimento próximo</span></div>
    <div><b>03</b><span>Praticidade para você</span></div>
  </div>
  <div class="band" id="destaques"><h2>Destaques</h2><span class="band-sub">Confira alguns produtos em evidência</span></div>
  <div class="cards featured-grid">
    <?php foreach ($featured as $p) product_card($p); ?>
    <?php if (!$featured): ?><p class="empty">Nenhum destaque cadastrado ainda.</p><?php endif; ?>
  </div>
  <div class="band" id="categorias"><h2>Encontre o que procura</h2><span class="band-sub">Explore nossas categorias e descubra os produtos</span></div>
  <div class="shop">
    <nav class="cats">
      <div class="cats-heading">CATEGORIAS</div>
      <a class="all <?= $current ? '' : 'on' ?>" href="<?= e(url('home')) ?>#categorias">Todos os produtos</a>
      <?php render_tree($tree, $openIds, $current['id'] ?? 0); ?>
    </nav>
    <div class="items" id="items"><?php require APP . '/views/home/_items.php'; ?></div>
  </div>
  <?php
    $mapQuery = ADDRESS . ', Bambuí, MG, Brasil';
    $mapUrl = MAPS_EMBED ?: ('https://maps.google.com/maps?q=' . rawurlencode($mapQuery) . '&output=embed');
  ?>
  <div class="section-heading"><div><span class="eyebrow">COMO CHEGAR</span><h2>Estamos perto de você</h2><p>Visite nossa loja em Bambuí - MG.</p></div><a href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode($mapQuery) ?>" target="_blank" rel="noopener">Abrir no Google Maps ↗</a></div>
  <iframe class="map" src="<?= e($mapUrl) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Localização da loja" allowfullscreen></iframe>
  <section class="contact" id="contato">
    <div class="contact-mark">✦</div><span class="eyebrow">ATENDIMENTO</span>
    <h2>Podemos ajudar você?</h2><p>Tem dúvidas, procura um produto ou quer fazer uma encomenda? Nossa equipe está pronta para conversar.</p>
    <a class="wa" href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" rel="noopener">💬 Conversar pelo WhatsApp <span>→</span></a>
  </section>
</div>
