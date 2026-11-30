<div class="box">
  <h2>Entrar</h2>
  <?php if ($err): ?><div class="flash err"><?= e($err) ?></div><?php endif; ?>
  <form method="post" action="<?= url('admin/login') ?>">
    <?= csrf_field() ?>
    <label>Usuário<input name="username" required autofocus autocomplete="username"></label>
    <label>Senha<input type="password" name="password" required autocomplete="current-password"></label>
    <button class="btn">ENTRAR</button>
  </form>
</div>
