<?php
// Acesso à Área do Candidato com CPF e senha (Figura 12). [recriado]
require __DIR__ . '/inc/bootstrap.php';

$erro = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $st = db()->prepare('SELECT id, senha_hash FROM candidatos WHERE cpf = ?');
    $st->execute([so_digitos($_POST['cpf'] ?? '')]);
    $c = $st->fetch();
    if ($c && password_verify((string) ($_POST['senha'] ?? ''), $c['senha_hash'])) {
        session_regenerate_id(true);
        $_SESSION['candidato_id'] = (int) $c['id'];
        redirecionar('area.php');
    }
    $erro = true;
}

topo('Área do Candidato');
?>
<form method="post" class="caixa-login">
  <?= csrf_campo() ?>
  <h2>Área do Candidato</h2>
  <?php if ($erro): ?>
    <p class="aviso aviso-erro">CPF ou senha incorretos. Verifique e tente novamente.</p>
  <?php endif; ?>
  <div class="linha"><label for="cpf">CPF:</label><input type="text" name="cpf" id="cpf" maxlength="14" required></div>
  <div class="linha"><label for="senha">Senha:</label><input type="password" name="senha" id="senha" required></div>
  <div class="botoes"><button type="submit">Entrar</button></div>
  <p class="dica">Esqueceu a senha? Procure a secretaria da escola para emitir a 2ª via.</p>
</form>
<p style="text-align:right"><a href="<?= h(url('index.php')) ?>">⬅ Voltar</a></p>
<?php rodape();
