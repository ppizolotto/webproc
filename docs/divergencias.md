# Divergências encontradas no relatório original (2007)

Ao transcrever o relatório de estágio, foram encontradas inconsistências entre o SQL impresso
(gerado pelo DBDesigner4), o Dicionário de Dados (Anexo C) e os prints do phpMyAdmin (Figuras 3 a 6).
Elas estão registradas aqui sem correção silenciosa. O arquivo `database/original_ddl_2006.sql`
mantém o texto como foi impresso.

## SQL não executável como impresso

| Onde | Problema |
| --- | --- |
| `tutor` | Após `ENGINE=MyISAM DEFAULT CHARSET=latin1` há uma linha solta `INDEX _tutor_FKIndex1( nome_candidato );` fora do `CREATE TABLE`, e falta o `;` antes dela. |
| `tutor` | A ligação com `candidato` é feita pelo **nome** do candidato (`nome_candidato` como chave primária), e não pelo `idcandidato`. Dois candidatos homônimos colidiriam. |
| `candidato` | Chave primária composta `(idcandidato, identidade)`, embora `idcandidato` já seja `auto_increment`. |
| geral | Mistura de `latin1` e `utf8` na mesma tabela e entre tabelas; o `grafico.php` envia `charset=iso-8859-1`. |

## SQL × Dicionário de Dados

| Campo | SQL impresso | Dicionário (Anexo C) |
| --- | --- | --- |
| `candidato.cidade_prova` | `varchar(15)` | `Varchar(150)` |
| `candidato.celular` | `varchar(20)` | `Varchar(9)` |
| `candidato.cpf` | aceita `NULL` | `NN` (obrigatório) |
| `candidato.descricao_cond_esp` | aceita `NULL` | `NN` (mas o texto diz que só aparece se a condição especial for "sim") |
| `candidato.estado` | `char(2)` | `Varchar(2)` |
| `editais.situacao` | `varchar(80)` | `varchar(15)` |
| `editais.edital` / `id_edital` | presentes | ausentes do dicionário |
| `tutor.dddtutor1`, `dddceltutor1`… | `int(11)` | `int(2)` |

## Funcionalidades descritas sem tabela correspondente

- **Notícias** (painel → "Noticias", exibidas na tela inicial)
- **Inserção de notas / classificação** (diagrama de contexto e conclusão)
- **Usuários do painel** (aba "Usuários" na Figura 17; login "Administrador" e "Último acesso")

Na recriação (`app/` + `database/schema.sql`), essas tabelas foram **criadas do zero** e estão marcadas como *recriado*.

## Outras observações

- O código original usa a extensão `mysql_*`, removida no PHP 7.0. Ele não roda em PHP atual.
- O `grafico.php` monta SQL concatenando strings (`WHERE escolha_curso='".$curso."'`), o que hoje seria vulnerável a SQL injection.
- A senha do candidato era gravada em texto puro (`senha varchar(25)`).
- A conclusão do relatório registra que o sistema **não foi implantado por completo no processo 2006/2007** por estar inacabado. A versão que rodou nos anos seguintes não está documentada neste relatório.
