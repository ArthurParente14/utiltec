<?php
$adminSections = [
  'categorias' => 'Categorias',
  'produtos' => 'Produtos',
  'fornecedores' => 'Fornecedores',
  'usuarios' => 'Usuários'
];
?>
<section class="admin-workspace">
  <div class="admin-workspace-head">
    <div>
      <span class="admin-eyebrow">GESTÃO DA LOJA</span>
      <h1>Menu do sistema</h1>
      <p>Escolha uma área para gerenciar os cadastros do Útil'Tec.</p>
    </div>
    <span class="admin-status"><i></i> Painel administrativo</span>
  </div>
  <nav class="admin-tabs" aria-label="Áreas de gerenciamento" role="tablist">
    <button class="admin-tab is-active" type="button" role="tab" aria-selected="true" aria-controls="panel-categorias" data-admin-tab="categorias"><span>▦</span> Categorias <b><?= count($cats) ?></b></button>
    <button class="admin-tab" type="button" role="tab" aria-selected="false" aria-controls="panel-produtos" data-admin-tab="produtos"><span>▣</span> Produtos <b><?= count($products) ?></b></button>
    <button class="admin-tab" type="button" role="tab" aria-selected="false" aria-controls="panel-fornecedores" data-admin-tab="fornecedores"><span>♧</span> Fornecedores <b><?= count($suppliers) ?></b></button>
    <button class="admin-tab" type="button" role="tab" aria-selected="false" aria-controls="panel-usuarios" data-admin-tab="usuarios"><span>♙</span> Usuários <b><?= count($users) ?></b></button>
  </nav>
</section>

<div class="admin-panels">
  <section class="admin-panel is-active" id="panel-categorias" role="tabpanel" data-admin-panel="categorias">
    <div class="admin-panel-title"><div><span class="admin-eyebrow">ORGANIZAÇÃO DO CATÁLOGO</span><h2>Categorias</h2><p>Crie e organize as categorias e subcategorias dos produtos.</p></div></div>
    <div class="admin-panel-card">
      <h3>Nova categoria</h3>
      <form method="post" action="<?= url('admin/category') ?>" class="row add">
        <?= csrf_field() ?>
        <input name="name" placeholder="Nome da categoria" required>
        <select name="parent_id"><option value="">Categoria principal</option>
          <?php foreach ($cats as $c): ?><option value="<?= (int)$c['id'] ?>">Dentro de: <?= e($c['label']) ?></option><?php endforeach; ?>
        </select>
        <button class="btn">＋ Criar categoria</button>
      </form>
      <div class="admin-list-heading"><b>Categorias cadastradas</b><small><?= count($cats) ?> registro(s)</small></div>
      <?php foreach ($cats as $c): ?>
      <div class="row admin-record" style="padding-left:<?= (int)$c['depth'] * 18 ?>px">
        <form method="post" action="<?= url('admin/category') ?>" class="inline grow">
          <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
          <input name="name" value="<?= e($c['name']) ?>" aria-label="Nome da categoria" required>
          <select name="parent_id" aria-label="Categoria superior"><option value="">Principal</option>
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
      <?php if (!$cats): ?><p class="empty">Nenhuma categoria cadastrada. Crie a primeira acima.</p><?php endif; ?>
    </div>
  </section>

  <section class="admin-panel" id="panel-produtos" role="tabpanel" data-admin-panel="produtos" hidden>
    <div class="admin-panel-title"><div><span class="admin-eyebrow">VITRINE DA LOJA</span><h2>Produtos</h2><p>Cadastre, edite e acompanhe o estoque dos seus produtos.</p></div><a class="btn admin-primary" href="<?= url('admin/product') ?>">＋ Novo produto</a></div>
    <div class="admin-panel-card admin-table-wrap">
      <table>
        <tr><th></th><th>Produto</th><th>Preço</th><th>Qtd.</th><th>Ações</th></tr>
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
      <?php if (!$products): ?><p class="empty">Nenhum produto cadastrado. Clique em “Novo produto” para começar.</p><?php endif; ?>
    </div>
  </section>

  <section class="admin-panel" id="panel-fornecedores" role="tabpanel" data-admin-panel="fornecedores" hidden>
    <div class="admin-panel-title"><div><span class="admin-eyebrow">PARCEIROS COMERCIAIS</span><h2>Fornecedores</h2><p>Gerencie seus fornecedores e contatos.</p></div></div>
    <div class="admin-panel-card">
      <h3>Novo fornecedor</h3>
      <form method="post" action="<?= url('admin/supplier') ?>" class="row add">
        <?= csrf_field() ?>
        <input name="name" placeholder="Nome do fornecedor" required>
        <input name="contact" placeholder="Pessoa de contato">
        <input name="phone" placeholder="Telefone">
        <input name="email" type="email" placeholder="E-mail">
        <button class="btn">＋ Cadastrar</button>
      </form>
      <div class="admin-list-heading"><b>Fornecedores cadastrados</b><small><?= count($suppliers) ?> registro(s)</small></div>
      <?php foreach ($suppliers as $s): ?>
        <div class="row admin-record">
          <span class="grow"><b><?= e($s['name']) ?></b><br><small><?= e($s['contact'] ?? '') ?> <?= e($s['phone'] ?? '') ?> <?= e($s['email'] ?? '') ?></small></span>
          <form method="post" action="<?= url('admin/supplier/delete') ?>" onsubmit="return confirm('Remover este fornecedor?')">
            <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><button class="btn sm danger">Excluir</button>
          </form>
        </div>
      <?php endforeach; ?>
      <?php if (!$suppliers): ?><p class="empty">Nenhum fornecedor cadastrado ainda.</p><?php endif; ?>
    </div>
  </section>

  <section class="admin-panel" id="panel-usuarios" role="tabpanel" data-admin-panel="usuarios" hidden>
    <div class="admin-panel-title"><div><span class="admin-eyebrow">ACESSO AO SISTEMA</span><h2>Usuários</h2><p>Crie contas para as pessoas que administram a loja.</p></div></div>
    <div class="admin-panel-card">
      <h3>Cadastrar usuário</h3>
      <form method="post" action="<?= url('admin/user/create') ?>" class="row add">
        <?= csrf_field() ?>
        <input name="username" placeholder="Nome de usuário" minlength="3" maxlength="50" required>
        <input type="password" name="password" placeholder="Senha (mínimo 8 caracteres)" minlength="8" required>
        <button class="btn">＋ Cadastrar usuário</button>
      </form>
      <div class="admin-list-heading"><b>Usuários com acesso</b><small><?= count($users) ?> registro(s)</small></div>
      <?php foreach ($users as $u): ?>
        <div class="row admin-record"><span class="grow">♙ &nbsp;<?= e($u['username']) ?> <?= (int)$u['id'] === (int)$_SESSION['uid'] ? '<small>(você)</small>' : '' ?></span></div>
      <?php endforeach; ?>
    </div>
  </section>
</div>
