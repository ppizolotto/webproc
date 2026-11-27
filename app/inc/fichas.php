<?php
// Fichas para impressão: Ficha 01 (candidato), 02 (colégio) e 03 (internato) — Figuras 8 e 9.
// Usadas pela Área do Candidato e pela "2ª Via" do painel administrativo.

/** Candidato a imprimir: o admin pode informar ?id=, o candidato só vê a própria ficha. */
function candidato_para_impressao(): array
{
    $id = null;
    if (admin_logado() && isset($_GET['id'])) {
        $id = (int) $_GET['id'];
    } elseif ($c = candidato_logado()) {
        $id = (int) $c['id'];
    }
    if (!$id) {
        redirecionar('login.php');
    }
    $st = db()->prepare('SELECT c.*, k.nome AS curso_nome FROM candidatos c JOIN cursos k ON k.id = c.curso_id WHERE c.id = ?');
    $st->execute([$id]);
    $c = $st->fetch();
    if (!$c) {
        http_response_code(404);
        exit('Inscrição não encontrada.');
    }
    $st = db()->prepare('SELECT * FROM responsaveis WHERE candidato_id = ?');
    $st->execute([$id]);
    $c['responsaveis'] = [];
    foreach ($st->fetchAll() as $r) {
        $c['responsaveis'][$r['tipo']] = $r;
    }
    return $c;
}

function campo(string $rotulo, ?string $valor, int $largura): string
{
    return '<div class="campo" style="width:' . $largura . '%"><span>' . h($rotulo) . '</span><div>' . h($valor) . '</div></div>';
}

function cabecalho_ficha(string $titulo, string $numero, string $quem): void
{
    $ano = date('Y');
    echo '<div class="cab">' . h(mb_strtoupper(cfg('instituicao') . ' - ' . cfg('unidade'))) . '</div>';
    echo '<div class="cab">' . h(mb_strtoupper(cfg('processo'))) . ' ' . $ano . '</div>';
    echo '<div class="numero">Ficha Nº ' . h($numero) . '<br><small>(' . h($quem) . ')</small></div>';
    echo '<div class="faixa">' . h($titulo) . '</div>';
}

function dados_basicos(array $c): void
{
    echo '<small>01. DADOS DO CANDIDATO — Inscrição nº <b>' . numero_inscricao((int) $c['id']) . '</b></small><br>';
    echo campo('Nome', $c['nome'], 62) . campo('Data de Nascimento', data_br($c['data_nasc']), 34);
    echo campo('Cidade Onde Realizará a Prova', $c['cidade_prova'], 31) . campo('Identidade', $c['identidade'], 31) . campo('CPF', cpf_formatar($c['cpf']), 32);
    echo campo('Situação em Relação ao Ensino Médio', $c['serie_aconcluir'], 31) . campo('Curso Escolhido', $c['curso_nome'], 65);
}

function endereco(array $c): void
{
    echo campo('Rua', $c['endereco'], 62) . campo('Nº', $c['numero'], 34);
    echo campo('Bairro', $c['bairro'], 31) . campo('Cidade', $c['cidade'], 31) . campo('UF / CEP', trim(($c['estado'] ?? '') . ' ' . ($c['cep'] ?? '')), 32);
    echo campo('Telefone', trim(($c['ddd_telefone'] ?? '') . ' ' . ($c['telefone'] ?? '')), 31)
        . campo('Celular', trim(($c['ddd_celular'] ?? '') . ' ' . ($c['celular'] ?? '')), 31)
        . campo('E-mail', $c['email'], 32);
}

function foto(array $c): string
{
    return '<div class="foto">' . ($c['foto'] ? '<img src="' . h(url($c['foto'])) . '" alt="Foto">' : 'Foto<br>(3x4)') . '</div>';
}

function ficha_inscricao(array $c): void
{
    echo '<div class="ficha">';
    cabecalho_ficha('COMPROVANTE DE INSCRIÇÃO', '01', 'do candidato');
    dados_basicos($c);
    echo '<div class="obs">Apresentar esta ficha no dia da prova de classificação com a fotocópia do recibo bancário e a carteira de identidade original.</div>';
    echo '</div><div class="recorte">✂ - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - - ✂</div>';

    echo '<div class="ficha" style="padding-bottom:20px">';
    cabecalho_ficha('FICHA DE INSCRIÇÃO', '02', 'do Colégio');
    dados_basicos($c);
    echo '<h2>Endereço Residencial</h2>';
    endereco($c);
    echo campo('Condições especiais para a prova', $c['condicao_especial'] ? 'Sim — ' . $c['descricao_cond_esp'] : 'Não', 62);
    echo campo('Solicitação de internato', $c['internato'] ? 'Sim' : 'Não', 34);
    echo '<div style="height:120px"></div>' . foto($c);
    echo '<div class="obs">Esta ficha deverá ser entregue ao Colégio com o recibo bancário original e fotocópia da carteira de identidade.</div>';
    echo '</div>';
}

function ficha_internato(array $c): void
{
    $instr = ['pai' => 'Nome do Pai (ou Responsável)', 'mae' => 'Nome da Mãe (ou Responsável)'];
    echo '<div class="ficha" style="padding-bottom:20px">';
    cabecalho_ficha('CADASTRO DO CANDIDATO PARA SOLICITAÇÃO DE INTERNATO', '03', 'do Colégio');
    dados_basicos($c);
    echo '<h2>Endereço Residencial</h2>';
    endereco($c);
    foreach ($instr as $tipo => $titulo) {
        $r = $c['responsaveis'][$tipo] ?? [];
        echo '<h2>' . h($titulo) . '</h2>';
        echo campo('Nome', $r['nome'] ?? '', 62) . campo('Idade', isset($r['idade']) ? (string) $r['idade'] : '', 34);
        echo campo('Grau de Instrução', $r['instrucao'] ?? '', 48) . campo('Profissão', $r['profissao'] ?? '', 48);
        echo campo('Telefone', trim(($r['ddd_telefone'] ?? '') . ' ' . ($r['telefone'] ?? '')), 31)
            . campo('Celular', trim(($r['ddd_celular'] ?? '') . ' ' . ($r['celular'] ?? '')), 31)
            . campo('E-mail', $r['email'] ?? '', 32);
    }
    echo '<p style="font-size:10px">OBS.: 1. O internato só será concedido ao candidato residente em local de comprovada dificuldade de acesso diário ao colégio, dentro dos horários estabelecidos.<br>'
        . '2. O número de vagas é limitado e, caso haja mais candidatos do que vagas disponíveis, terá preferência o candidato com maior idade.<br>'
        . 'ANEXAR DOCUMENTOS PARA SOLICITAR INTERNATO: cópia do comprovante de residência (conta de água ou de luz) e cópia da identidade do candidato.</p>';
    echo '<div class="assinaturas"><span>Assinatura do candidato ao Internato</span><span>Assinatura do Pai ou Responsável</span><span>Assinatura da Mãe ou Responsável</span></div>';
    echo '</div>';
}

function pagina_impressao(string $titulo, callable $corpo): void
{
    topo($titulo);
    echo '<div class="so-tela"><button onclick="window.print()">🖨 Imprimir</button> <a class="botao" href="javascript:history.back()">Voltar</a></div>';
    $corpo();
    rodape();
}
