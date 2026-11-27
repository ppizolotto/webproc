<?php
// Utilitários do painel administrativo.
require_once __DIR__ . '/bootstrap.php';

$ADMIN = exigir_admin();

function topo_admin(string $titulo): void
{
    global $ADMIN;
    topo($titulo, ['admin' => $ADMIN, 'sair' => url('admin/sair.php')]);
}

/** Botão de ação via POST (excluir, confirmar...), com CSRF e confirmação opcional. */
function botao_post(string $acao, array $campos, string $rotulo, string $titulo, ?string $confirmar = null): string
{
    $html = '<form method="post" action="' . h($acao) . '"' . ($confirmar ? ' onsubmit="return confirm(\'' . h($confirmar) . '\')"' : '') . '>' . csrf_campo();
    foreach ($campos as $k => $v) {
        $html .= '<input type="hidden" name="' . h($k) . '" value="' . h((string) $v) . '">';
    }
    return $html . '<button type="submit" title="' . h($titulo) . '">' . $rotulo . '</button></form>';
}

/** Consulta de candidatos com filtros comuns (pesquisa, pagamento, relatórios, 2ª via). */
function buscar_candidatos(array $f, string $ordem = 'c.nome'): array
{
    $where = [];
    $p = [];
    if (($f['busca'] ?? '') !== '') {
        $b = trim($f['busca']);
        $where[] = '(c.nome LIKE ? OR c.cpf = ? OR c.id = ?)';
        array_push($p, '%' . $b . '%', so_digitos($b), ctype_digit(ltrim($b, '0')) ? (int) $b : 0);
    }
    foreach (['curso_id' => 'c.curso_id', 'cidade_prova' => 'c.cidade_prova', 'status' => 'c.status', 'internato' => 'c.internato'] as $k => $col) {
        if (isset($f[$k]) && $f[$k] !== '') {
            $where[] = "$col = ?";
            $p[] = $f[$k];
        }
    }
    $sql = 'SELECT c.*, k.nome AS curso_nome FROM candidatos c JOIN cursos k ON k.id = c.curso_id'
        . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY $ordem";
    $st = db()->prepare($sql);
    $st->execute($p);
    return $st->fetchAll();
}

/** Campos de filtro reutilizáveis. */
function filtros_html(array $f, array $mostrar = ['busca', 'curso_id', 'cidade_prova', 'status', 'internato']): string
{
    $opt = function (array $opcoes, $atual): string {
        $h = '<option value="">Todos</option>';
        foreach ($opcoes as $v => $r) {
            $h .= '<option value="' . h((string) $v) . '"' . ((string) $v === (string) ($atual ?? '') ? ' selected' : '') . '>' . h($r) . '</option>';
        }
        return $h;
    };
    $h = '';
    if (in_array('busca', $mostrar, true)) {
        $h .= '<div><label class="rot">Nome, CPF ou nº inscrição</label><input type="text" name="busca" value="' . h($f['busca'] ?? '') . '"></div>';
    }
    if (in_array('curso_id', $mostrar, true)) {
        $h .= '<div><label class="rot">Curso</label><select name="curso_id">' . $opt(array_column(cursos(), 'nome', 'id'), $f['curso_id'] ?? '') . '</select></div>';
    }
    if (in_array('cidade_prova', $mostrar, true)) {
        $c = cfg('cidades_prova');
        $h .= '<div><label class="rot">Cidade da prova</label><select name="cidade_prova">' . $opt(array_combine($c, $c), $f['cidade_prova'] ?? '') . '</select></div>';
    }
    if (in_array('status', $mostrar, true)) {
        $h .= '<div><label class="rot">Pagamento</label><select name="status">' . $opt(['1' => 'Confirmado', '0' => 'Pendente'], $f['status'] ?? '') . '</select></div>';
    }
    if (in_array('internato', $mostrar, true)) {
        $h .= '<div><label class="rot">Internato</label><select name="internato">' . $opt(['1' => 'Sim', '0' => 'Não'], $f['internato'] ?? '') . '</select></div>';
    }
    return $h;
}
