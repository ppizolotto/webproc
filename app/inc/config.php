<?php
// Configuração do WEBPROC (recriação 2026).
// Padrão de servidor local: usuário "root" sem senha. Ajuste conforme o seu MySQL/MariaDB.

return [
    'db' => [
        'host' => getenv('WEBPROC_DB_HOST') ?: '127.0.0.1',
        'name' => getenv('WEBPROC_DB_NAME') ?: 'webproc',
        'user' => getenv('WEBPROC_DB_USER') ?: 'root',
        'pass' => getenv('WEBPROC_DB_PASS') ?: '',
    ],
    // Textos do cabeçalho, como nas telas originais de 2006/2007.
    'instituicao' => 'Universidade Federal de Santa Catarina',
    'unidade'     => 'Colégio Agrícola de Camboriú',
    'sigla'       => 'C|A|C',
    'processo'    => 'Processo Classificatório',

    // Listas conforme a ficha manual de 2006 (docs/telas/fig10-ficha-manual.png).
    'cidades_prova' => ['Camboriú', 'Chapecó', 'Medianeira'],
    'series' => ['1ª Série', '2ª Série', '3ª Série', 'Já concluiu'],
    'instrucao' => [
        'Ensino Fundamental (1º Grau) Incompleto',
        'Ensino Fundamental (1º Grau) Completo',
        'Ensino Médio (2º Grau) Incompleto',
        'Ensino Médio (2º Grau) Completo',
        'Ensino Superior Incompleto',
        'Ensino Superior Completo',
    ],
    'ufs' => ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'],

    // [simulado] Guia de Recolhimento da União — valor apenas ilustrativo.
    'taxa_inscricao' => 30.00,
];
