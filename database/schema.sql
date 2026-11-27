-- WEBPROC — schema recriado (PHP 8 + MySQL 8 / MariaDB 10+)
-- Baseado no modelo original de 2006 (ver original_ddl_2006.sql e docs/divergencias.md).
-- Mudanças em relação ao original estão comentadas com [mudança] e tabelas novas com [recriado].

CREATE DATABASE IF NOT EXISTS webproc CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE webproc;
SET NAMES utf8mb4;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS responsaveis, candidatos, cursos, editais, noticias, usuarios;
SET FOREIGN_KEY_CHECKS = 1;

-- Original: cursos (idcurso, nome_curso, escolaridade_curso, vagas)
CREATE TABLE cursos (
  id                 INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome               VARCHAR(100) NOT NULL,            -- [mudança] era varchar(50)
  escolaridade       VARCHAR(30)  NOT NULL,            -- escolaridade exigida do candidato
  vagas              INT UNSIGNED NOT NULL DEFAULT 0,
  icone              VARCHAR(20)  NOT NULL DEFAULT 'geral', -- [recriado] substitui os if() de imagem do grafico.php
  aberto             TINYINT(1)   NOT NULL DEFAULT 1,  -- coluna "Status" da Figura 18
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Original: editais (data_inicial, nome_edital, data_final, edital, situacao, id_edital)
CREATE TABLE editais (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome          VARCHAR(200) NOT NULL,
  arquivo       VARCHAR(150) NOT NULL,                 -- caminho do PDF enviado por upload
  data_inicial  DATE NOT NULL,
  data_final    DATE NOT NULL,
  -- [mudança] "situacao" deixou de ser gravada: é calculada pelas datas (Em Aberto / Inscrições Encerradas)
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Original: candidato
CREATE TABLE candidatos (
  id                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT, -- número de inscrição
  nome                 VARCHAR(255) NOT NULL,
  senha_hash           VARCHAR(255) NOT NULL,          -- [mudança] era senha em texto puro varchar(25)
  identidade           VARCHAR(20)  NOT NULL,
  cpf                  CHAR(11)     NOT NULL,          -- [mudança] só dígitos; login da área do candidato
  data_nasc            DATE NOT NULL,
  endereco             VARCHAR(255) NULL,
  numero               VARCHAR(10)  NULL,
  bairro               VARCHAR(150) NULL,
  cidade               VARCHAR(150) NULL,
  estado               CHAR(2)      NULL,
  cep                  CHAR(8)      NULL,              -- [mudança] era int (perdia zeros à esquerda)
  ddd_telefone         CHAR(2)      NULL,
  telefone             VARCHAR(10)  NULL,
  ddd_celular          CHAR(2)      NULL,
  celular              VARCHAR(10)  NULL,
  email                VARCHAR(150) NULL,
  serie_aconcluir      VARCHAR(30)  NOT NULL,          -- situação em relação ao ensino médio
  cidade_prova         VARCHAR(150) NOT NULL,
  curso_id             INT UNSIGNED NOT NULL,          -- [mudança] era o nome do curso em texto (escolha_curso)
  condicao_especial    TINYINT(1)   NOT NULL DEFAULT 0,
  descricao_cond_esp   VARCHAR(255) NULL,
  internato            TINYINT(1)   NOT NULL DEFAULT 0,
  status               TINYINT(1)   NOT NULL DEFAULT 0, -- 0 = aguardando pagamento, 1 = confirmada
  foto                 VARCHAR(100) NULL,
  nota                 DECIMAL(5,2) NULL,              -- [recriado] inserção de notas
  classificacao        INT UNSIGNED NULL,              -- [recriado] calculada a partir das notas
  criado_em            DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_cpf (cpf),
  KEY idx_curso (curso_id),
  CONSTRAINT fk_candidato_curso FOREIGN KEY (curso_id) REFERENCES cursos (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Original: tutor (nometutor1..., nometutor2...) ligado por nome_candidato
-- [mudança] normalizado: uma linha por responsável, ligada pelo id do candidato
CREATE TABLE responsaveis (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  candidato_id  BIGINT UNSIGNED NOT NULL,
  tipo          ENUM('pai','mae') NOT NULL,
  nome          VARCHAR(250) NOT NULL,
  instrucao     VARCHAR(100) NULL,
  idade         TINYINT UNSIGNED NULL,
  profissao     VARCHAR(200) NULL,
  ddd_telefone  CHAR(2)      NULL,
  telefone      VARCHAR(10)  NULL,
  ddd_celular   CHAR(2)      NULL,
  celular       VARCHAR(10)  NULL,
  email         VARCHAR(150) NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_cand_tipo (candidato_id, tipo),
  CONSTRAINT fk_resp_candidato FOREIGN KEY (candidato_id) REFERENCES candidatos (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [recriado] usuários do painel de controle (aba "Usuários", Figura 17)
CREATE TABLE usuarios (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  login          VARCHAR(50)  NOT NULL,
  nome           VARCHAR(100) NOT NULL,
  senha_hash     VARCHAR(255) NOT NULL,
  ultimo_acesso  DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uk_login (login)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- [recriado] notícias exibidas na tela inicial (descritas no item 10º-12º semana)
CREATE TABLE noticias (
  id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  titulo     VARCHAR(200) NOT NULL,
  texto      TEXT NOT NULL,
  publicada  DATE NOT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
