<?php
// Cadastro de Editais com upload do arquivo. [recriado a partir da descrição no relatório]
// "faz o upload do arquivo para uma pasta específica ficando gravado no banco apenas o endereço do arquivo"
require __DIR__ . '/../inc/admin.php';

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    if (($_POST['acao'] ?? '') === 'excluir') {
        $st = db()->prepare('SELECT arquivo FROM editais WHERE id = ?');
        $st->execute([(int) $_POST['id']]);
        if ($arq = $st->fetchColumn()) {
            db()->prepare('DELETE FROM editais WHERE id = ?')->execute([(int) $_POST['id']]);
            $usado = db()->prepare('SELECT COUNT(*) FROM editais WHERE arquivo = ?');
            $usado->execute([$arq]);
            if (!$usado->fetchColumn() && str_starts_with($arq, 'uploads/editais/') && basename($arq) !== 'exemplo.pdf') {
                @unlink(APP_ROOT . '/' . $arq);
            }
            flash('Edital excluído.');
        }
        redirecionar('admin/editais.php');
    }

    $nome = mb_substr(trim((string) ($_POST['nome'] ?? '')), 0, 200);
    $ini = data_iso((string) ($_POST['data_inicial'] ?? ''));
    $fim = data_iso((string) ($_POST['data_final'] ?? ''));
    if ($nome === '') $erros[] = 'Informe o título do edital.';
    if (!$ini || !$fim || $fim < $ini) $erros[] = 'Datas inválidas.';
    $ok = ($_FILES['arquivo']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK;
    if (!$ok || (new finfo(FILEINFO_MIME_TYPE))->file($_FILES['arquivo']['tmp_name']) !== 'application/pdf') {
        $erros[] = 'Envie o edital em PDF.';
    } elseif ($_FILES['arquivo']['size'] > 10 * 1024 * 1024) {
        $erros[] = 'O PDF deve ter no máximo 10 MB.';
    }
    if (!$erros) {
        $arq = 'uploads/editais/' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.pdf';
        if (move_uploaded_file($_FILES['arquivo']['tmp_name'], APP_ROOT . '/' . $arq)) {
            db()->prepare('INSERT INTO editais (nome, arquivo, data_inicial, data_final) VALUES (?,?,?,?)')->execute([$nome, $arq, $ini, $fim]);
            flash('Edital cadastrado.');
            redirecionar('admin/editais.php');
        }
        $erros[] = 'Não foi possível gravar o arquivo (verifique permissões da pasta uploads/editais).';
    }
}

$editais = db()->query('SELECT * FROM editais ORDER BY data_inicial DESC')->fetchAll();
$hoje = date('Y-m-d');
topo_admin('Editais');
?>
<table class="lista">
  <tr><th>Edital</th><th>Início</th><th>Fim</th><th>Situação</th><th>Ações</th></tr>
  <?php foreach ($editais as $e): $aberto = $hoje >= $e['data_inicial'] && $hoje <= $e['data_final']; ?>
    <tr>
      <td><a href="<?= h(url($e['arquivo'])) ?>" target="_blank">📄 <?= h($e['nome']) ?></a></td>
      <td class="c"><?= h(data_br($e['data_inicial'])) ?></td>
      <td class="c"><?= h(data_br($e['data_final'])) ?></td>
      <td class="c <?= $aberto ? 'verde' : 'vermelho' ?>"><?= $aberto ? 'Em Aberto' : ($hoje < $e['data_inicial'] ? 'Em breve' : 'Encerrado') ?></td>
      <td class="acoes"><?= botao_post('', ['acao' => 'excluir', 'id' => $e['id']], '❌', 'Excluir', 'Excluir este edital?') ?></td>
    </tr>
  <?php endforeach; ?>
</table>
<p class="total">Total de editais: <?= count($editais) ?></p>

<h2>Cadastrar edital</h2>
<?php if ($erros): ?><div class="erros"><?= implode('<br>', array_map('h', $erros)) ?></div><?php endif; ?>
<form method="post" enctype="multipart/form-data">
  <?= csrf_campo() ?>
  <div class="grade">
    <div class="c6"><label class="rot" for="nome">Título (aparece na página inicial)</label><input type="text" name="nome" id="nome" value="<?= h($_POST['nome'] ?? '') ?>" required></div>
    <div class="c2"><label class="rot" for="data_inicial">Início das inscrições</label><input type="date" name="data_inicial" id="data_inicial" value="<?= h($_POST['data_inicial'] ?? '') ?>" required></div>
    <div class="c2"><label class="rot" for="data_final">Fim das inscrições</label><input type="date" name="data_final" id="data_final" value="<?= h($_POST['data_final'] ?? '') ?>" required></div>
    <div class="c2"><label class="rot" for="arquivo">Arquivo (PDF)</label><input type="file" name="arquivo" id="arquivo" accept="application/pdf" required></div>
  </div>
  <div class="botoes"><button type="submit">Cadastrar</button></div>
</form>
<?php rodape();
