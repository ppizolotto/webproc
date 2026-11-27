<?php
// Notícias exibidas na tela inicial. [recriado a partir da descrição no relatório]
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    if (($_POST['acao'] ?? '') === 'excluir') {
        db()->prepare('DELETE FROM noticias WHERE id = ?')->execute([(int) $_POST['id']]);
        flash('Notícia excluída.');
    } else {
        $titulo = mb_substr(trim((string) ($_POST['titulo'] ?? '')), 0, 200);
        $texto = trim((string) ($_POST['texto'] ?? ''));
        if ($titulo === '' || $texto === '') {
            flash('Preencha título e texto.', 'erro');
        } else {
            db()->prepare('INSERT INTO noticias (titulo, texto, publicada) VALUES (?, ?, CURDATE())')->execute([$titulo, $texto]);
            flash('Notícia publicada.');
        }
    }
    redirecionar('admin/noticias.php');
}

$lista = db()->query('SELECT * FROM noticias ORDER BY publicada DESC, id DESC')->fetchAll();
topo_admin('Notícias');
?>
<table class="lista">
  <tr><th>Data</th><th>Título</th><th>Ações</th></tr>
  <?php foreach ($lista as $n): ?>
    <tr><td class="c"><?= h(data_br($n['publicada'])) ?></td><td><?= h($n['titulo']) ?></td>
        <td class="acoes"><?= botao_post('', ['acao' => 'excluir', 'id' => $n['id']], '❌', 'Excluir', 'Excluir esta notícia?') ?></td></tr>
  <?php endforeach; ?>
</table>
<h2>Nova notícia</h2>
<form method="post">
  <?= csrf_campo() ?>
  <label class="rot" for="titulo">Título</label><input type="text" name="titulo" id="titulo" required>
  <label class="rot" for="texto" style="margin-top:6px">Texto</label><textarea name="texto" id="texto" rows="4" required></textarea>
  <div class="botoes"><button type="submit">Publicar</button></div>
</form>
<?php rodape();
