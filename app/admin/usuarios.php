<?php
// Usuários do painel (aba "Usuários" da Figura 17). [recriado]
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $acao = $_POST['acao'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    if ($acao === 'excluir') {
        if ($id === $ADMIN['id']) {
            flash('Você não pode excluir o próprio usuário.', 'erro');
        } else {
            db()->prepare('DELETE FROM usuarios WHERE id = ?')->execute([$id]);
            flash('Usuário excluído.');
        }
    } elseif ($acao === 'senha') {
        $s = (string) ($_POST['senha'] ?? '');
        if (strlen($s) < 8) {
            flash('A senha deve ter pelo menos 8 caracteres.', 'erro');
        } else {
            db()->prepare('UPDATE usuarios SET senha_hash = ? WHERE id = ?')->execute([password_hash($s, PASSWORD_DEFAULT), $id]);
            flash('Senha alterada.');
        }
    } else {
        $login = trim((string) ($_POST['login'] ?? ''));
        $nome = trim((string) ($_POST['nome'] ?? ''));
        $s = (string) ($_POST['senha'] ?? '');
        if (!preg_match('/^[a-z0-9._-]{3,50}$/i', $login) || $nome === '' || strlen($s) < 8) {
            flash('Preencha login (3+ letras/números), nome e senha (8+ caracteres).', 'erro');
        } else {
            try {
                db()->prepare('INSERT INTO usuarios (login, nome, senha_hash) VALUES (?,?,?)')->execute([$login, $nome, password_hash($s, PASSWORD_DEFAULT)]);
                flash('Usuário criado.');
            } catch (PDOException $e) {
                flash('Já existe um usuário com esse login.', 'erro');
            }
        }
    }
    redirecionar('admin/usuarios.php');
}

$lista = db()->query('SELECT id, login, nome, ultimo_acesso FROM usuarios ORDER BY nome')->fetchAll();
topo_admin('Usuários');
?>
<table class="lista">
  <tr><th>Login</th><th>Nome</th><th>Último acesso</th><th>Nova senha</th><th>Excluir</th></tr>
  <?php foreach ($lista as $u): ?>
    <tr>
      <td><?= h($u['login']) ?></td><td><?= h($u['nome']) ?></td>
      <td class="c"><?= $u['ultimo_acesso'] ? h(date('d/m/Y H:i', strtotime($u['ultimo_acesso']))) : '—' ?></td>
      <td class="acoes"><form method="post"><?= csrf_campo() ?><input type="hidden" name="acao" value="senha"><input type="hidden" name="id" value="<?= $u['id'] ?>">
        <input type="password" name="senha" minlength="8" style="width:110px" required> <button type="submit" style="border:1px solid #666;font-size:11px">OK</button></form></td>
      <td class="acoes"><?= $u['id'] === $ADMIN['id'] ? '' : botao_post('', ['acao' => 'excluir', 'id' => $u['id']], '❌', 'Excluir', 'Excluir este usuário?') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<h2>Novo usuário</h2>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="acao" value="criar">
  <div class="grade">
    <div class="c2"><label class="rot">Login</label><input type="text" name="login" required></div>
    <div class="c2"><label class="rot">Nome</label><input type="text" name="nome" required></div>
    <div class="c2"><label class="rot">Senha (8+)</label><input type="password" name="senha" minlength="8" required></div>
  </div>
  <div class="botoes"><button type="submit">Criar</button></div>
</form>
<?php rodape();
