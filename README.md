# WEBPROC — Sistema de Inscrição para Processos Classificatórios

Sistema web de inscrição online e gestão de processos seletivos ("vestibulinho"), desenvolvido em **2006** como trabalho de conclusão (Relatório de Estágio Curricular) do **Curso Técnico em Informática do Colégio Agrícola de Camboriú (CAC/UFSC)**.

Este repositório reúne duas coisas:

1. **O código original** que sobreviveu no relatório impresso, transcrito sem alterações (`original/`).
2. **Uma recriação funcional em PHP 8**, reconstruída em 2026 a partir do relatório, dos prints das telas, do dicionário de dados e do modelo ER (`app/`).

> Recriação para portfólio. Todos os dados de exemplo são fictícios. Não é um sistema oficial de nenhuma instituição.

| Tela inicial (2006) | Recriação (2026) |
| --- | --- |
| ![Original](docs/telas/fig11-tela-inicial.png) | ![Recriação](docs/recriacao/01-inicio.png) |
| ![Gráfico original](docs/telas/fig14-grafico-candidato-vaga.png) | ![Gráfico recriado](docs/recriacao/02-grafico.png) |
| ![Painel original](docs/telas/fig18-painel-cursos.png) | ![Painel recriado](docs/recriacao/07-painel-cursos.png) |

## Contexto

Até então, o candidato baixava a ficha, preenchia à mão e levava até a escola. As inscrições eram digitadas uma a uma em planilha e a relação candidato/vaga era contada manualmente. O WEBPROC levou isso para a web:

- **Candidato:** inscrição online com foto, impressão da ficha e da guia de pagamento, 2ª via com CPF e senha, gráfico de candidatos por vaga em tempo real, editais e consulta de nota.
- **Escola:** painel de controle para cursos e vagas, upload de editais, confirmação de pagamento, relatórios, notas e classificação, usuários e backup.

Stack original (2006): PHP 5.1, MySQL 5.0, Apache 2.2 (Apache2Triad), HTML/CSS/JavaScript, Dreamweaver MX 2004 e DBDesigner 4.

## O que é original e o que foi recriado

| Funcionalidade (diagrama de contexto) | Status | Observação |
| --- | --- | --- |
| Gráfico candidato/vaga | **original** → modernizado | Código completo no relatório (`original/grafico.php`); `app/grafico.php` é a versão em PDO |
| Estrutura do banco (4 tabelas) | **original** → corrigido | SQL impresso em `database/original_ddl_2006.sql`; versão corrigida em `database/schema.sql` |
| Tela inicial / menu | recriado | A partir do print (Figura 11) |
| Ficha de inscrição online | recriado | A partir do print (Figura 7) |
| Fichas 01/02 (comprovante e ficha do colégio) | recriado | A partir do print (Figura 8) |
| Ficha 03 (internato) | recriado | A partir do print (Figura 9) |
| Login por CPF e senha, Área do Candidato | recriado | Figuras 12 e 13 |
| Editais | recriado | Figura 15 |
| Painel: login, cursos | recriado | Figuras 16 a 18 |
| Painel: editais (upload), pesquisa, pagamento, relatórios, 2ª via, backup | recriado | Só descritos em texto no relatório |
| Notícias, usuários do painel | recriado | Descritos no relatório, sem tabela no modelo original |
| Inserção de notas e classificação | recriado | Citados no diagrama de contexto e na conclusão, sem tela nem tabela |
| Guia de pagamento (GRU) | **simulado** | Página ilustrativa, sem código de barras nem valor bancário |

As inconsistências encontradas no material original (SQL que não executa, campos divergentes entre SQL e dicionário de dados) estão em [`docs/divergencias.md`](docs/divergencias.md).

## Estrutura

```
original/      código de 2006 transcrito do relatório (não roda em PHP 7+, usa mysql_*)
app/           recriação funcional (PHP 8 + PDO)
  admin/       painel de controle
  inc/         configuração, conexão, layout e funções
  assets/      CSS
  uploads/     fotos dos candidatos e PDFs dos editais
database/      SQL original, schema recriado e dados fictícios
docs/telas/    figuras do relatório original (2007)
docs/recriacao/ telas da recriação
```

## Como rodar (servidor local)

Requisitos: Apache (ou outro servidor web) com PHP 8.1+ e as extensões `pdo_mysql`, `mbstring` e `fileinfo` habilitadas no `php.ini`, e MySQL 8 ou MariaDB 10.4+.

1. Copie o repositório para a pasta pública do servidor web, por exemplo `C:\laragon\www\webcac`.
2. Importe o banco (HeidiSQL, phpMyAdmin ou linha de comando):
   ```
   mysql -u root < database/schema.sql
   mysql -u root < database/seed.sql
   ```
3. Ajuste o usuário e a senha do banco em `app/inc/config.php` se não forem `root` sem senha.
4. Acesse `http://localhost/webcac/app/`.

Acessos de demonstração (dados fictícios):

| Onde | Login | Senha |
| --- | --- | --- |
| Área Restrita (`/app/admin/`) | `admin` | `webproc2006` |
| Área do Candidato | CPF `111.444.777-35` | `demo123` |

O edital de demonstração fica aberto por 30 dias a partir da importação do `seed.sql`. Depois disso, cadastre um edital novo no painel para reabrir as inscrições.

Troque a senha do `admin` em **Usuários** antes de usar fora do ambiente local.

## O que mudou na recriação

- `mysql_*` → **PDO** com consultas preparadas (o original concatenava strings no SQL).
- Senhas com **`password_hash`** (o original guardava em texto puro).
- Proteção **CSRF** nos formulários, escape de HTML na saída e validação de upload (tipo real do arquivo).
- Banco em **InnoDB/utf8mb4** com chaves estrangeiras: candidato ligado ao curso por id (antes pelo nome) e responsáveis ligados ao candidato por id (antes pelo nome).
- Situação do edital calculada pelas datas, em vez de gravada.
- Layout responsivo e impressão das fichas pelo navegador (`Ctrl+P`).

## Autor

**Paulo Carlos Pizolotto Filho** — Técnico em Informática (CAC/UFSC, 2007).

## Licença

[MIT](LICENSE): uso livre, inclusive comercial, mantendo o aviso de copyright.
