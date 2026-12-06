<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex"><title>Admin · <?= e(STORE_NAME) ?></title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>"><link rel="stylesheet" href="<?= asset('css/admin-crop.css') ?>">
</head>
<body class="admin">
<header class="top"><div class="wrap">
  <a href="<?= url('admin') ?>" class="adm-title">Painel · <?= e(STORE_NAME) ?></a>
  <span>
    <a class="login" href="<?= url('home') ?>">Ver site</a>
    <?php if (!empty($_SESSION['uid'])): ?>
      <a class="login" href="<?= url('admin/profile') ?>">Minha conta</a>
      <form method="post" action="<?= url('admin/logout') ?>" class="inline"><?= csrf_field() ?><button class="login">Sair</button></form>
    <?php endif; ?>
  </span>
</div></header>
<div class="wrap pad">
<?php if (!empty($_SESSION['flash'])): [$ft, $fm] = $_SESSION['flash']; unset($_SESSION['flash']); ?><div class="flash <?= e($ft) ?>"><?= e($fm) ?></div><?php endif; ?>
<?php require $content; ?>
</div>
<script src="<?= asset('js/admin.js') ?>"></script></body></html>