<?php
// Tela inicial — Menu de Acesso (Figura 11). [recriado a partir do print]
require __DIR__ . '/inc/bootstrap.php';

$cursos = cursos(true);
$noticias = db()->query('SELECT * FROM noticias ORDER BY publicada DESC, id DESC LIMIT 3')->fetchAll();
$edital = edital_aberto();

topo('Início');
?>
<div class="inicio">
  <ul class="menu-inicial">
    <li><a href="<?= h(url('inscricao.php')) ?>">📝 Realizar Inscrição</a></li>
    <li><a href="<?= h(url('login.php')) ?>">🔑 Acessar Área do Candidato</a></li>
    <li><a href="<?= h(url('grafico.php')) ?>">📈 Gráfico de Inscritos</a></li>
    <li><a href="<?= h(url('admin/login.php')) ?>">🔒 Área Restrita</a></li>
    <li><a href="<?= h(url('editais.php')) ?>">📄 Edital do Processo Classificatório</a></li>
  </ul>
  <ul class="lista-cursos">
    <?php foreach ($cursos as $c): ?>
      <li><?= icone_curso($c['icone']) ?><?= h($c['nome']) ?></li>
    <?php endforeach; ?>
  </ul>
</div>

<?php if (!$edital): ?>
  <p class="aviso aviso-erro">Inscrições encerradas no momento.</p>
<?php endif; ?>

<?php foreach ($noticias as $n): ?>
  <div class="noticias">
    <b><?= h(data_br($n['publicada'])) ?> — <?= h($n['titulo']) ?></b><br>
    <?= nl2br(h($n['texto'])) ?>
  </div>
<?php endforeach; ?>
<?php rodape();
