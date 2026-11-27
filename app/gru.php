<?php
// Guia de Recolhimento da União (GRU). [simulado]
// O relatório cita a impressão da GRU, mas não mostra a guia. Esta página é apenas
// ilustrativa: não gera código de barras nem tem validade bancária.
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/fichas.php';

$c = candidato_para_impressao();
pagina_impressao('Guia de Pagamento', function () use ($c) {
    echo '<div class="ficha">';
    cabecalho_ficha('GUIA DE RECOLHIMENTO — TAXA DE INSCRIÇÃO', 'GRU', 'simulada');
    echo campo('Contribuinte', $c['nome'], 62) . campo('CPF', cpf_formatar($c['cpf']), 34);
    echo campo('Referência (nº de inscrição)', numero_inscricao((int) $c['id']), 31);
    echo campo('Curso', $c['curso_nome'], 65);
    echo campo('Valor', 'R$ ' . number_format((float) cfg('taxa_inscricao'), 2, ',', '.'), 31);
    echo campo('Vencimento', data_br(edital_aberto()['data_final'] ?? null), 31);
    echo '<div class="obs">DOCUMENTO DEMONSTRATIVO — SEM VALOR BANCÁRIO. Na versão original a guia era emitida conforme orientação da escola.</div>';
    echo '</div>';
});
