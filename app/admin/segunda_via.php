<?php
// 2ª Via da Inscrição pela escola (candidato que esqueceu a senha). [recriado]
// Também permite definir uma nova senha para o candidato.
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $nova = (string) ($_POST['nova_senha'] ?? '');
    if (strlen($nova) < 6) {
        flash('A nova senha deve ter pelo menos 6 caracteres.', 'erro');
    } else {
        db()->prepare('UPDATE candidatos SET senha_hash = ? WHERE id = ?')->execute([password_hash($nova, PASSWORD_DEFAULT), (int) $_POST['id']]);
        flash('Senha do candidato redefinida.');
    }
    header('Location: ' . url('admin/segunda_via.php') . '?busca=' . urlencode((string) ($_POST['busca'] ?? '')));
    exit;
}

$f = $_GET;
$lista = ($f['busca'] ?? '') !== '' ? buscar_candidatos($f) : [];
topo_admin('2ª Via');
?>
<form method="get" class="filtros">
  <?= filtros_html($f, ['busca']) ?>
  <div><button type="submit">🔍 Buscar</button></div>
</form>
<?php if (($f['busca'] ?? '') !== ''): ?>
  <table class="lista">
    <tr><th>Inscrição</th><th>Nome</th><th>CPF</th><th>Imprimir</th><th>Nova senha</th></tr>
    <?php foreach ($lista as $c): ?>
      <tr>
        <td class="c"><?= numero_inscricao((int) $c['id']) ?></td>
        <td><?= h($c['nome']) ?></td>
        <td class="c"><?= h(cpf_formatar($c['cpf'])) ?></td>
        <td class="acoes">
          <a href="<?= h(url('ficha.php?id=' . $c['id'])) ?>" target="_blank" title="Ficha de inscrição">📄</a>
          <a href="<?= h(url('gru.php?id=' . $c['id'])) ?>" target="_blank" title="Guia de pagamento">💲</a>
          <?php if ($c['internato']): ?><a href="<?= h(url('ficha_internato.php?id=' . $c['id'])) ?>" target="_blank" title="Ficha internato">🏠</a><?php endif; ?>
        </td>
        <td class="acoes">
          <form method="post" onsubmit="return confirm('Redefinir a senha deste candidato?')">
            <?= csrf_campo() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><input type="hidden" name="busca" value="<?= h($f['busca']) ?>">
            <input type="password" name="nova_senha" minlength="6" style="width:100px" required> <button type="submit" style="border:1px solid #666;font-size:11px">OK</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
  <?php if (!$lista): ?><p>Nenhum candidato encontrado.</p><?php endif; ?>
<?php endif; ?>
<?php rodape();
