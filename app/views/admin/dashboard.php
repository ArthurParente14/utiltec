<div class="admin-menu box">
  <strong>Menu do sistema</strong>
  <nav class="row">
    <a class="btn sm" href="#categorias-admin">Categorias</a>
    <a class="btn sm" href="#fornecedores">Fornecedores</a>
    <a class="btn sm" href="#usuarios">Usuários</a>
    <a class="btn sm" href="<?= url('admin/profile') ?>">Meus dados e senha</a>
  </nav>
</div>
<div class="cols">
  <section id="categorias-admin">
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
        <td><?= money($p['price']) ?></td><td><?= (int)$p['stock'] ?></td>
        <td class="act"><a class="btn sm" href="<?= url('admin/product', ['id' => $p['id']]) ?>">Editar</a>
          <form method="post" action="<?= url('admin/product/delete') ?>" class="inline" onsubmit="return confirm('Apagar este produto?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="btn sm danger">Excluir</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </table>
    <?php if (!$products): ?><p class="empty">Nenhum produto cadastrado.</p><?php endif; ?>
  </section>
  <section id="fornecedores">
    <h2>Fornecedores <small>(terceiro tipo de cadastro)</small></h2>
    <form method="post" action="<?= url('admin/supplier') ?>" class="row add">
      <?= csrf_field() ?>
      <input name="name" placeholder="Nome do fornecedor" required>
      <input name="contact" placeholder="Pessoa de contato">
      <input name="phone" placeholder="Telefone">
      <input name="email" type="email" placeholder="E-mail">
      <button class="btn">Cadastrar</button>
    </form>
    <?php foreach ($suppliers as $s): ?>
      <div class="row">
        <span class="grow"><b><?= e($s['name']) ?></b><br><small><?= e($s['contact'] ?? '') ?> <?= e($s['phone'] ?? '') ?> <?= e($s['email'] ?? '') ?></small></span>
        <form method="post" action="<?= url('admin/supplier/delete') ?>" onsubmit="return confirm('Remover este fornecedor?')">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn sm danger">Excluir</button>
        </form>
      </div>
    <?php endforeach; ?>
    <?php if (!$suppliers): ?><p class="empty">Nenhum fornecedor cadastrado.</p><?php endif; ?>
  </section>
  <section id="usuarios">
    <h2>Usuários</h2>
    <form method="post" action="<?= url('admin/user/create') ?>" class="row add">
      <?= csrf_field() ?>
      <input name="username" placeholder="Novo usuário" minlength="3" maxlength="50" required>
      <input type="password" name="password" placeholder="Senha (mínimo 8 caracteres)" minlength="8" required>
      <button class="btn">Cadastrar usuário</button>
    </form>
    <?php foreach ($users as $u): ?>
      <div class="row"><span class="grow"><?= e($u['username']) ?> <?= (int)$u['id'] === (int)$_SESSION['uid'] ? '<small>(você)</small>' : '' ?></span></div>
    <?php endforeach; ?>
  </section>
</div>
