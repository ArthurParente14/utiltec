<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Admin · <?= e(STORE_NAME) ?></title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>"><link rel="stylesheet" href="<?= asset('css/admin-crop.css') ?>">
</head>
<body class="admin">
<header class="top"><div class="wrap">
  <a href="<?= url('admin') ?>" class="adm-title">♧ &nbsp;Painel · <?= e(STORE_NAME) ?></a>
  <nav class="admin-top-actions" aria-label="Navegação da conta">
    <a class="login" href="<?= url('home') ?>"><span class="nav-ico">↗</span> Ver site</a>
    <?php if (!empty($_SESSION['uid'])): ?>
      <a class="login" href="<?= url('admin/profile') ?>"><span class="nav-ico">♙</span> Minha conta</a>
      <a class="login" href="<?= url('admin/profile') ?>#password"><span class="nav-ico">⚿</span> Alterar senha</a>
      <form method="post" action="<?= url('admin/logout') ?>" class="inline"><?= csrf_field() ?><button class="login"><span class="nav-ico">⇥</span> Sair</button></form>
      <a class="login" href="<?= url('admin') ?>"><span class="nav-ico">←</span> Voltar</a>
    <?php endif; ?>
  </nav>
</div></header>
<div class="wrap pad">
<?php if (!empty($_SESSION['flash'])): [$ft, $fm] = $_SESSION['flash']; unset($_SESSION['flash']); ?><div class="flash <?= e($ft) ?>"><?= e($fm) ?></div><?php endif; ?>
<?php require $content; ?>
</div>
<script src="<?= asset('js/admin.js') ?>"></script>
<script>
document.querySelectorAll('[data-admin-tab]').forEach(function(tab){
  tab.addEventListener('click',function(){
    var name=tab.getAttribute('data-admin-tab');
    document.querySelectorAll('[data-admin-tab]').forEach(function(item){
      var active=item===tab;
      item.classList.toggle('is-active',active);
      item.setAttribute('aria-selected',active?'true':'false');
    });
    document.querySelectorAll('[data-admin-panel]').forEach(function(panel){
      var active=panel.getAttribute('data-admin-panel')===name;
      panel.hidden=!active;
      panel.classList.toggle('is-active',active);
    });
  });
});
</script>
</body></html>
