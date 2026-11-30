<h3 class="t"><?= $path ? e(implode(' › ', array_column($path, 'name'))) : 'Todos os produtos' ?></h3>
<div class="cards">
  <?php foreach ($products as $p) product_card($p); ?>
  <?php if (!$products): ?><p class="empty">Nenhum produto nesta categoria.</p><?php endif; ?>
</div>
