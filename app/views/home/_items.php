<h3 class="t">
  <?php if (!empty($search)): ?>
    Resultados para “<?= e($search) ?>”
  <?php else: ?>
    <?= $path ? e(implode(' › ', array_column($path, 'name'))) : 'Todos os produtos' ?>
  <?php endif; ?>
</h3>
<div class="cards">
  <?php foreach ($products as $p) product_card($p); ?>
  <?php if (!$products): ?><p class="empty"><?= !empty($search) ? 'Nenhum produto encontrado. Tente outro termo.' : 'Nenhum produto nesta categoria.' ?></p><?php endif; ?>
</div>
