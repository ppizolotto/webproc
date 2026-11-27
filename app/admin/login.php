<?php
// Login do Painel Administrativo — Área Restrita (Figura 16). [recriado]
require __DIR__ . '/../inc/bootstrap.php';

$erro = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $st = db()->prepare('SELECT * FROM usuarios WHERE login = ?');
    $st->execute([trim((string) ($_POST['login'] ?? ''))]);
    $u = $st->fetch();
    if ($u && password_verify((string) ($_POST['senha'] ?? ''), $u['senha_hash'])) {
        session_regenerate_id(true);
        // guarda o acesso anterior para exibir "Último acesso", como na Figura 17
        $_SESSION['admin'] = ['id' => (int) $u['id'], 'nome' => $u['nome'], 'login' => $u['login'], 'ultimo_acesso' => $u['ultimo_acesso']];
        db()->prepare('UPDATE usuarios SET ultimo_acesso = NOW() WHERE id = ?')->execute([$u['id']]);
        redirecionar('admin/index.php');
    }
    $erro = true;
}

topo('Área Restrita');
?>
<form method="post" class="caixa-login">
  <?= csrf_campo() ?>
  <h2>Área Restrita</h2>
  <?php if ($erro): ?><p class="aviso aviso-erro">Login ou senha incorretos.</p><?php endif; ?>
  <div class="linha"><label for="login">Login:</label><input type="text" name="login" id="login" required></div>
  <div class="linha"><label for="senha">Senha:</label><input type="password" name="senha" id="senha" required></div>
  <div class="botoes"><button type="submit">Entrar</button></div>
</form>
<p style="text-align:right"><a href="<?= h(url('index.php')) ?>">⬅ Voltar</a></p>
<?php rodape();
