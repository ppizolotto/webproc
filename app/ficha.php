<?php
// Ficha de Inscrição para Impressão — Fichas 01 e 02 (Figura 8). [recriado a partir do print]
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/fichas.php';

$c = candidato_para_impressao();
pagina_impressao('Ficha de Inscrição', fn() => ficha_inscricao($c));
