-- Transcrição fiel do SQL impresso no relatório de estágio (2006/2007), gerado pelo DBDesigner4.
-- ATENÇÃO: não executa como está (ver docs/divergencias.md). Mantido como registro histórico.

CREATE TABLE candidato (
idcandidato bigint(20) NOT NULL auto_increment,
nome varchar(255) collate utf8_unicode_ci NOT NULL,
senha varchar(25) character set latin1 NOT NULL,
identidade varchar(20) character set latin1 NOT NULL default '',
cpf varchar(14) collate utf8_unicode_ci default NULL,
data_nasc date NOT NULL,
endereco varchar(255) collate utf8_unicode_ci default NULL,
numero varchar(5) collate utf8_unicode_ci default NULL,
bairro varchar(150) collate utf8_unicode_ci default NULL,
estado char(2) collate utf8_unicode_ci default NULL,
cidade varchar(150) collate utf8_unicode_ci default NULL,
cep int(10) unsigned default NULL,
telefone_convencional_contato varchar(9) collate utf8_unicode_ci default NULL,
ddd_convencional int(2) NOT NULL,
serie_aconcluir varchar(15) collate utf8_unicode_ci NOT NULL,
email varchar(150) collate utf8_unicode_ci default NULL,
celular varchar(20) character set latin1 default NULL,
ddd_celular int(2) NOT NULL,
cidade_prova varchar(15) collate utf8_unicode_ci NOT NULL,
escolha_curso varchar(255) collate utf8_unicode_ci NOT NULL,
condicao_esp_prova char(3) collate utf8_unicode_ci NOT NULL,
descricao_cond_esp varchar(255) collate utf8_unicode_ci default NULL,
internato varchar(3) collate utf8_unicode_ci NOT NULL default 'Não',
`status` int(11) NOT NULL default '0',
fotocandidato varchar(100) collate utf8_unicode_ci NOT NULL,
PRIMARY KEY (idcandidato,identidade)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci PACK_KEYS=0;
CREATE TABLE cursos (
idcurso int(11) NOT NULL auto_increment,
nome_curso varchar(50) NOT NULL,
escolaridade_curso varchar(20) NOT NULL,
vagas int(11) NOT NULL,
PRIMARY KEY (idcurso)
) ENGINE=MyISAM DEFAULT CHARSET=latin1 PACK_KEYS=0;
CREATE TABLE editais (
data_inicial date NOT NULL,
nome_edital varchar(200) collate utf8_unicode_ci NOT NULL,
data_final date NOT NULL,
edital varchar(150) collate utf8_unicode_ci NOT NULL,
situacao varchar(80) collate utf8_unicode_ci NOT NULL default 'Em Aberto',
id_edital int(11) NOT NULL auto_increment,
PRIMARY KEY (id_edital)
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
CREATE TABLE tutor (
nome_candidato varchar(250) character set utf8 collate utf8_unicode_ci NOT NULL,
nometutor1 varchar(250) character set utf8 collate utf8_unicode_ci NOT NULL,
instrucaotutor1 varchar(250) character set utf8 collate utf8_unicode_ci NOT NULL,
idadetutor1 int(10) unsigned NOT NULL default '0',
funcaotutor1 varchar(200) character set utf8 collate utf8_unicode_ci default NULL,
dddtutor1 int(11) default NULL,
telefonetutor1 varchar(9) default NULL,
dddceltutor1 int(11) NOT NULL,
celulartutor1 varchar(9) NOT NULL,
emailtutor1 varchar(150) character set utf8 collate utf8_unicode_ci NOT NULL,
nometutor2 varchar(250) character set utf8 collate utf8_unicode_ci NOT NULL,
instrucaotutor2 varchar(250) character set utf8 collate utf8_unicode_ci NOT NULL,
idadetutor2 int(11) NOT NULL,
funcaotutor2 varchar(200) character set utf8 collate utf8_unicode_ci NOT NULL,
dddtutor2 int(11) NOT NULL,
telefonetutor2 varchar(9) NOT NULL,
dddceltutor2 int(11) NOT NULL,
celulartutor2 varchar(9) NOT NULL,
emailtutor2 varchar(150) character set utf8 collate utf8_unicode_ci NOT NULL,
PRIMARY KEY (nome_candidato)
) ENGINE=MyISAM DEFAULT CHARSET=latin1
INDEX _tutor_FKIndex1( nome_candidato );
