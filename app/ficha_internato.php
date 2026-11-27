<?php
// Ficha de Inscrição para o Internato — Ficha 03 (Figura 9). [recriado a partir do print]
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/fichas.php';

$c = candidato_para_impressao();
pagina_impressao('Ficha Internato', fn() => ficha_internato($c));
