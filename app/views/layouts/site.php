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
<a class="fab" href="https://wa.me/<?= e(WHATSAPP) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">💬</a>
<!-- Música em loop: coloque o arquivo em public/audio/musica.mp3 -->
<button id="bgmBtn" class="bgm" type="button" aria-label="Tocar ou pausar música">▶</button>
<audio id="bgm" src="<?= asset('audio/musica.mp3') ?>" loop preload="none"></audio>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
