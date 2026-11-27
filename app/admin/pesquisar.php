<?php
// Pesquisa de candidatos com escolha das colunas exibidas. [recriado]
// "possibilita que o administrador escolha apenas o que ele deseja que seja mostrado na tela"
require __DIR__ . '/../inc/admin.php';

$colunas = [
    'id' => 'Inscrição', 'nome' => 'Nome', 'cpf' => 'CPF', 'identidade' => 'Identidade', 'data_nasc' => 'Nascimento',
    'curso_nome' => 'Curso', 'cidade_prova' => 'Cidade da prova', 'serie_aconcluir' => 'Escolaridade',
    'cidade' => 'Cidade', 'email' => 'E-mail', 'celular' => 'Celular', 'internato' => 'Internato',
    'condicao_especial' => 'Cond. especial', 'status' => 'Pagamento', 'nota' => 'Nota',
];
$f = $_GET;
$sel = array_values(array_intersect(array_keys($colunas), (array) ($f['col'] ?? ['id', 'nome', 'cpf', 'curso_nome', 'status'])));
$pesquisou = isset($f['pesquisar']);
$lista = $pesquisou ? buscar_candidatos($f) : [];

function valor(array $c, string $k): string
{
    return match ($k) {
        'id' => numero_inscricao((int) $c['id']),
        'cpf' => cpf_formatar($c['cpf']),
        'data_nasc' => data_br($c['data_nasc']),
        'internato', 'condicao_especial' => $c[$k] ? 'Sim' : 'Não',
        'status' => $c['status'] ? 'Confirmado' : 'Pendente',
        'celular' => trim(($c['ddd_celular'] ?? '') . ' ' . ($c['celular'] ?? '')),
        'nota' => $c['nota'] === null ? '' : number_format((float) $c['nota'], 2, ',', ''),
        default => (string) ($c[$k] ?? ''),
    };
}

topo_admin('Pesquisar');
?>
<form method="get">
  <div class="filtros"><?= filtros_html($f) ?></div>
  <div class="filtros">
    <b>Mostrar:</b>
    <?php foreach ($colunas as $k => $r): ?>
      <label><input type="checkbox" name="col[]" value="<?= h($k) ?>"<?= in_array($k, $sel, true) ? ' checked' : '' ?>> <?= h($r) ?></label>
    <?php endforeach; ?>
  </div>
  <div class="botoes"><button type="submit" name="pesquisar" value="1">🔍 Pesquisar</button></div>
</form>

<?php if ($pesquisou): ?>
  <table class="lista">
    <tr><?php foreach ($sel as $k): ?><th><?= h($colunas[$k]) ?></th><?php endforeach; ?></tr>
    <?php foreach ($lista as $c): ?>
      <tr><?php foreach ($sel as $k): ?><td><?= h(valor($c, $k)) ?></td><?php endforeach; ?></tr>
    <?php endforeach; ?>
  </table>
  <p class="total">Total: <?= count($lista) ?> candidato(s)</p>
<?php endif; ?>
<?php rodape();
