<div class="cols">
  <section>
    <h2>Categorias</h2>
    <form method="post" action="<?= url('admin/category') ?>" class="row add">
      <?= csrf_field() ?>
      <input name="name" placeholder="Nova categoria" required>
      <select name="parent_id"><option value="">(categoria principal)</option>
        <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>">Dentro de: <?= e($c['label']) ?></option><?php endforeach; ?>
      </select>
      <button class="btn">Criar</button>
    </form>
    <?php foreach ($cats as $c): ?>
    <div class="row" style="padding-left:<?= (int)$c['depth'] * 18 ?>px">
      <form method="post" action="<?= url('admin/category') ?>" class="inline grow">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
        <input name="name" value="<?= e($c['name']) ?>" required>
        <select name="parent_id"><option value="">(principal)</option>
          <?php foreach ($cats as $o): if ($o['id'] == $c['id']) continue; ?>
          <option value="<?= (int)$o['id'] ?>" <?= $o['id'] == $c['parent_id'] ? 'selected' : '' ?>><?= e($o['label']) ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn sm">Salvar</button>
      </form>
      <form method="post" action="<?= url('admin/category/delete') ?>" class="inline" onsubmit="return confirm('Apagar esta categoria, as subcategorias e TODOS os produtos dentro dela?')">
        <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>"><button class="btn sm danger">Excluir</button>
      </form>
    </div>
    <?php endforeach; ?>
    <?php if (!$cats): ?><p class="empty">Crie a primeira categoria acima.</p><?php endif; ?>
  </section>

  <section>
    <h2>Produtos <a class="btn sm" href="<?= url('admin/product') ?>">+ Novo produto</a></h2>
    <table>
      <tr><th></th><th>Produto</th><th>Preço</th><th>Qtd.</th><th></th></tr>
      <?php foreach ($products as $p): ?>
      <tr class="<?= $p['active'] ? '' : 'off' ?>">
        <td><?= $p['image'] ? '<img class="th" src="' . asset('uploads/' . rawurlencode($p['image'])) . '" alt="">' : '📦' ?></td>
        <td><b><?= e($p['name']) ?></b><br><small><?= e($p['cat']) ?><?= $p['featured'] ? ' · ⭐ destaque' : '' ?><?= $p['active'] ? '' : ' · oculto' ?></small></td>
        <td><?= money($p['price']) ?></td>
        <td><?= (int)$p['stock'] ?></td>
        <td class="act">
          <a class="btn sm" href="<?= url('admin/product', ['id' => $p['id']]) ?>">Editar</a>
          <form method="post" action="<?= url('admin/product/delete') ?>" class="inline" onsubmit="return confirm('Apagar este produto?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn sm danger">Excluir</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php if (!$products): ?><p class="empty">Nenhum produto cadastrado.</p><?php endif; ?>
  </section>
</div>
