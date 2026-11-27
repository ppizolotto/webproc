<?php
// Backup do banco de dados em arquivo .sql. [recriado a partir da descrição no relatório]
// Gera um dump simples (estrutura + dados) sem depender do mysqldump estar no PATH.
require __DIR__ . '/../inc/admin.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verificar();
    $pdo = db();
    // ordem respeitando as chaves estrangeiras
    $tabelas = ['cursos', 'editais', 'noticias', 'usuarios', 'candidatos', 'responsaveis'];
    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="webproc-backup-' . date('Ymd-His') . '.sql"');
    echo "-- Backup WEBPROC gerado em " . date('d/m/Y H:i:s') . "\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS = 0;\n\n";
    foreach ($tabelas as $t) {
        $create = $pdo->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM)[1];
        echo "DROP TABLE IF EXISTS `$t`;\n$create;\n\n";
        $st = $pdo->query("SELECT * FROM `$t`");
        while ($linha = $st->fetch(PDO::FETCH_ASSOC)) {
            $vals = array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote((string) $v), $linha);
            echo "INSERT INTO `$t` (`" . implode('`,`', array_keys($linha)) . "`) VALUES (" . implode(',', $vals) . ");\n";
        }
        echo "\n";
    }
    echo "SET FOREIGN_KEY_CHECKS = 1;\n";
    exit;
}

$cont = [];
foreach (['candidatos', 'cursos', 'editais', 'usuarios', 'noticias'] as $t) {
    $cont[$t] = db()->query("SELECT COUNT(*) FROM `$t`")->fetchColumn();
}
topo_admin('Backup');
?>
<h1>Backup do banco de dados</h1>
<table class="lista">
  <?php foreach ($cont as $t => $n): ?><tr><td><?= h(ucfirst($t)) ?></td><td class="c"><?= $n ?> registro(s)</td></tr><?php endforeach; ?>
</table>
<p>O arquivo gerado contém a estrutura e os dados de todas as tabelas e pode ser restaurado pelo HeidiSQL ou phpMyAdmin.
As fotos e PDFs da pasta <code>uploads/</code> não entram no arquivo: copie a pasta separadamente.</p>
<form method="post"><?= csrf_campo() ?><div class="botoes"><button type="submit">💾 Gerar backup</button></div></form>
<?php rodape();
