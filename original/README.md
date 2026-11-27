# Código original (2006)

Arquivos transcritos do Relatório de Estágio Curricular (maio/2007). O conteúdo é literal; a indentação e as linhas em branco não foram preservadas na extração do .doc. É o único código-fonte que sobreviveu no relatório.

| Arquivo | Origem no relatório |
| --- | --- |
| `grafico.php` | Seção 4.2.4 (7ª a 9ª semana) — gráfico candidato/vaga |
| `phpinfo.php` | Seção 4.2.4 (2ª e 3ª semana) — teste do Apache2Triad |

O SQL original está em `../database/original_ddl_2006.sql`.

## Por que não roda hoje

- Usa a extensão `mysql_*` (`mysql_query`, `mysql_fetch_array`, `mysql_num_rows`), removida no **PHP 7.0** (2015).
- Inclui `conexao.php`, que não aparece no relatório.
- Usa short tags `<?` e `charset=iso-8859-1`.
- Referencia imagens (`imagens/logocac.png`, `trator3.png` etc.) que não foram preservadas.

Ele está aqui como registro histórico. A versão modernizada fica em `../app/grafico.php`.
