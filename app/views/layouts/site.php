<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e(STORE_NAME) ?> · Praticidade e tecnologia para sua rotina</title>
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body class="site">
<!-- Lateral esquerda: coloque sua imagem em public/img/lateral.jpg -->
<aside class="side" aria-hidden="true"></aside>
<main>
  <header class="top"><div class="wrap">
    <a href="<?= url('home') ?>"><img src="<?= asset('img/logo.jpg') ?>" alt="<?= e(STORE_NAME) ?>"></a>
    <a class="login" href="<?= url('admin') ?>">👤 Login</a>
  </div></header>
  <?php require $content; ?>
  <footer>© <?= date('Y') ?> <?= e(STORE_NAME) ?> · Praticidade e tecnologia para sua rotina.<br><a>Desenvolvido por: <br> Mark Stembark<br>
      Arthur Parente<br>
      Breno Henrique
    </a></footer>
</main>
<aside class="side side-right" aria-hidden="true"></aside>
<a class="fab" href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>
<!-- Música ambiente original gerada no navegador -->
<button id="bgmBtn" class="bgm" type="button" aria-label="Tocar ou pausar música ambiente" title="Música ambiente">▶</button>
<script src="<?= asset('js/app.js') ?>?v=20261206-2"></script>
</body>
</html>
