<?php
// Encerra a sessão do candidato (no original: encerra.php?acao=volta).
require __DIR__ . '/inc/bootstrap.php';
unset($_SESSION['candidato_id']);
session_regenerate_id(true);
redirecionar('index.php');
