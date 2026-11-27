<?php
// Cadastro/edição de curso. [recriado]
require __DIR__ . '/../inc/admin.php';

$icones = ['informatica' => 'Informática', 'info_medio' => 'Informática + Ensino Médio', 'agro' => 'Agropecuária',
    'agro_medio' => 'Agropecuária + Ensino Médio', 'ambiente' => 'Meio Ambiente', 'imoveis' => 'Transações Imobiliárias', 'geral' => 'Outro'];
$escolaridades = ['Ensino Fundamental', 'Ensino Médio'];

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$c = ['nome' => '', 'escolaridade' => 'Ensino Médio', 'vagas' => 0, 'icone' => 'geral', 'aberto' => 1];
if ($id) {
    $st = db()->prepare('SELECT * FROM cursos WHERE id = ?');
    $st->execute([$id]);
    $c = $st->fetch() ?: redirecionar('admin/index.php');
}

$erros = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $c['nome'] = mb_substr(trim((string) ($_POST['nome'] ?? '')), 0, 100);
    $c['escolaridade'] = in_array($_POST['escolaridade'] ?? '', $escolaridades, true) ? $_POST['escolaridade'] : 'Ensino Médio';
    $c['vagas'] = max(0, (int) ($_POST['vagas'] ?? 0));
    $c['icone'] = array_key_exists($_POST['icone'] ?? '', $icones) ? $_POST['icone'] : 'geral';
    if ($c['nome'] === '') $erros[] = 'Informe o nome do curso.';
    if ($c['vagas'] < 1) $erros[] = 'Informe o número de vagas.';
    if (!$erros) {
        if ($id) {
            db()->prepare('UPDATE cursos SET nome=?, escolaridade=?, vagas=?, icone=? WHERE id=?')
                ->execute([$c['nome'], $c['escolaridade'], $c['vagas'], $c['icone'], $id]);
        } else {
            db()->prepare('INSERT INTO cursos (nome, escolaridade, vagas, icone) VALUES (?,?,?,?)')
                ->execute([$c['nome'], $c['escolaridade'], $c['vagas'], $c['icone']]);
        }
        flash('Curso salvo.');
        redirecionar('admin/index.php');
    }
}

topo_admin('Curso');
?>
<h1><?= $id ? 'Editar curso' : 'Cadastrar curso' ?></h1>
<?php if ($erros): ?><div class="erros"><?= implode('<br>', array_map('h', $erros)) ?></div><?php endif; ?>
<form method="post">
  <?= csrf_campo() ?><input type="hidden" name="id" value="<?= $id ?>">
  <div class="grade">
    <div class="c6"><label class="rot" for="nome">Nome do curso</label><input type="text" name="nome" id="nome" value="<?= h($c['nome']) ?>" required></div>
    <div class="c2"><label class="rot" for="escolaridade">Escolaridade exigida</label>
      <select name="escolaridade" id="escolaridade"><?php foreach ($escolaridades as $e): ?>
        <option<?= $e === $c['escolaridade'] ? ' selected' : '' ?>><?= h($e) ?></option><?php endforeach; ?></select></div>
    <div class="c2"><label class="rot" for="vagas">Vagas</label><input type="number" min="1" name="vagas" id="vagas" value="<?= (int) $c['vagas'] ?>"></div>
    <div class="c2"><label class="rot" for="icone">Ícone</label>
      <select name="icone" id="icone"><?php foreach ($icones as $k => $r): ?>
        <option value="<?= h($k) ?>"<?= $k === $c['icone'] ? ' selected' : '' ?>><?= h($r) ?></option><?php endforeach; ?></select></div>
  </div>
  <div class="botoes"><a class="botao" href="<?= h(url('admin/index.php')) ?>">Cancelar</a> <button type="submit">Salvar</button></div>
</form>
<?php rodape();
