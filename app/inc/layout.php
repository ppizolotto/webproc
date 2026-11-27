<?php
// Cabeçalho e rodapé no estilo das telas de 2006 (Figuras 11 a 18 do relatório).

function topo(string $titulo, array $opcoes = []): void
{
    $sair = $opcoes['sair'] ?? null;      // URL do botão "sair"
    $admin = $opcoes['admin'] ?? false;   // mostra as abas do painel
    $f = flash();
    ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($titulo) ?> - WEBPROC</title>
<link rel="stylesheet" href="<?= h(url('assets/estilo.css')) ?>">
</head>
<body>
<div class="pagina">
  <header class="banner">
    <div class="banner-texto">
      <strong><?= h(cfg('instituicao')) ?></strong>
      <strong><?= h(cfg('unidade')) ?></strong>
    </div>
    <div class="sigla"><?= h(cfg('sigla')) ?></div>
    <?php if ($sair): ?>
      <a class="sair" href="<?= h($sair) ?>" title="Sair">⏻</a>
    <?php endif; ?>
  </header>
  <?php if ($admin): abas_admin($admin); endif; ?>
  <main>
  <?php if ($f): ?>
    <p class="aviso aviso-<?= h($f['tipo']) ?>"><?= h($f['msg']) ?></p>
  <?php endif;
}

function abas_admin(array $usuario): void
{
    $abas = [
        'index.php'      => ['Cursos', '📝'],
        'editais.php'    => ['Editais', '📂'],
        'pesquisar.php'  => ['Pesquisar', '🔍'],
        'pagamento.php'  => ['Pagamento', '💲'],
        'notas.php'      => ['Notas', '🏅'],
        'relatorios.php' => ['Relatórios', '📊'],
        'segunda_via.php'=> ['2ª Via', '📄'],
        'noticias.php'   => ['Notícias', '📰'],
        'usuarios.php'   => ['Usuários', '👥'],
        'backup.php'     => ['Backup', '💾'],
    ];
    $atual = basename($_SERVER['SCRIPT_NAME']);
    echo '<nav class="abas">';
    foreach ($abas as $arq => [$rotulo, $ico]) {
        $cls = $arq === $atual ? ' class="ativa"' : '';
        echo '<a' . $cls . ' href="' . h(url('admin/' . $arq)) . '"><span aria-hidden="true">' . $ico . '</span> ' . h($rotulo) . '</a>';
    }
    echo '</nav>';
    echo '<div class="bemvindo">Bem Vindo: <b>' . h($usuario['nome']) . '</b>';
    if (!empty($usuario['ultimo_acesso'])) {
        echo ' - Último acesso: <b>' . h(date('d/m/Y - H:i', strtotime($usuario['ultimo_acesso']))) . '</b>';
    }
    echo '</div>';
}

function rodape(): void
{
    ?>
  </main>
  <footer class="rodape">
    <?= h(cfg('instituicao')) ?> - <?= h(cfg('unidade')) ?> - WEBPROC
    <small>Recriação para portfólio (2026) do sistema original de 2006 · dados fictícios · não é um sistema oficial</small>
  </footer>
</div>
</body>
</html>
<?php
}
