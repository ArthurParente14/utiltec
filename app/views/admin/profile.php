 <div class="box wide admin-profile-box">
  <span class="admin-eyebrow">CONFIGURAÇÕES DA CONTA</span>
  <h2>Minha conta</h2>
  <p>Atualize seu nome de usuário e mantenha sua senha segura.</p>
  <form method="post" action="<?= url('admin/profile/save') ?>">
    <?= csrf_field() ?>
    <label>Nome de usuário
      <input name="username" value="<?= e($account['username'] ?? '') ?>" minlength="3" maxlength="50" required autocomplete="username">
    </label>
    <hr>
    <h3 id="password">Alterar senha</h3>
    <p>Para sua segurança, informe a senha atual antes de definir uma nova.</p>
    <label>Senha atual<input type="password" name="current_password" autocomplete="current-password"></label>
    <label>Nova senha<input type="password" name="new_password" minlength="8" autocomplete="new-password"></label>
    <label>Confirme a nova senha<input type="password" name="confirm_password" minlength="8" autocomplete="new-password"></label>
    <button class="btn">Salvar alterações</button>
    <a class="btn sm" href="<?= url('admin') ?>">Voltar ao painel</a>
  </form>
</div>
