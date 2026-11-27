-- Dados de exemplo FICTÍCIOS para demonstração. Nenhum dado real de candidato.
-- Os CPFs gerados têm dígito verificador propositalmente inválido (exceto o 111.444.777-35, CPF de teste conhecido).
-- Login do painel: admin / webproc2006  (troque após instalar)
-- Candidato demo: CPF 111.444.777-35 / senha demo123
SET NAMES utf8mb4;
USE webproc;

INSERT INTO cursos (id,nome,escolaridade,vagas,icone,aberto) VALUES
(1,'Técnico em Meio Ambiente (1 ano)','Ensino Médio',120,'ambiente',1),
(2,'Técnico em Transações Imobiliárias (1 ano e meio)','Ensino Médio',30,'imoveis',1),
(3,'Técnico em Informática (2 anos)','Ensino Médio',30,'informatica',1),
(4,'Técnico em Agropecuária (2 anos)','Ensino Médio',60,'agro',1),
(5,'Técnico em Agropecuária e Ensino Médio (3 anos)','Ensino Fundamental',120,'agro_medio',1),
(6,'Técnico em Informática e Ensino Médio (3 anos)','Ensino Fundamental',120,'info_medio',1);

INSERT INTO usuarios (login,nome,senha_hash) VALUES ('admin','Administrador','$2y$10$aWdON4iHAoG7x62s5HdhmOI6Ebp/80A3Fhpqm1UjG2ZAl.qRjtIEG');

INSERT INTO editais (nome,arquivo,data_inicial,data_final) VALUES
('Processo Seletivo 02/2006','uploads/editais/exemplo.pdf','2006-10-01','2006-11-17'),
('Processo Seletivo 01/2007','uploads/editais/exemplo.pdf','2007-04-25','2007-05-28'),
('Processo Seletivo (demonstração)','uploads/editais/exemplo.pdf',CURDATE() - INTERVAL 10 DAY,CURDATE() + INTERVAL 30 DAY);

INSERT INTO noticias (titulo,texto,publicada) VALUES
('Inscrições abertas','As inscrições para o processo classificatório estão abertas. Consulte o edital.',CURDATE());

INSERT INTO candidatos (nome,senha_hash,identidade,cpf,data_nasc,endereco,numero,bairro,cidade,estado,cep,email,serie_aconcluir,cidade_prova,curso_id,internato,status) VALUES
('Candidato Demonstração','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000000','11144477735','1990-01-10','Rua Fictícia','10','Centro','Camboriú','SC','88340000','candidato0@exemplo.invalid','3ª Série','Camboriú',1,1,1),
('Ana Beatriz Fictícia','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000137','88120827342','1991-02-11','Rua Fictícia','11','Centro','Balneário Camboriú','SC','88340000','candidato1@exemplo.invalid','3ª Série','Chapecó',1,0,0),
('Bruno Exemplo Souza','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000274','22025388013','1992-03-12','Rua Fictícia','12','Centro','Itajaí','SC','88340000','candidato2@exemplo.invalid','3ª Série','Medianeira',2,0,1),
('Carla Demo Lima','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000411','76671561151','1993-04-13','Rua Fictícia','13','Centro','Camboriú','SC','88340000','candidato3@exemplo.invalid','3ª Série','Camboriú',3,0,1),
('Diego Teste Ramos','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000548','85365997230','1990-05-14','Rua Fictícia','14','Centro','Balneário Camboriú','SC','88340000','candidato4@exemplo.invalid','3ª Série','Chapecó',4,1,0),
('Eduarda Modelo Reis','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000685','51159334031','1991-06-15','Rua Fictícia','15','Centro','Itajaí','SC','88340000','candidato5@exemplo.invalid','Já concluiu','Medianeira',5,0,1),
('Felipe Amostra Costa','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000822','29775999759','1992-07-16','Rua Fictícia','16','Centro','Camboriú','SC','88340000','candidato6@exemplo.invalid','Já concluiu','Camboriú',6,0,1),
('Gabriela Ficção Melo','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1000959','22589510463','1993-08-17','Rua Fictícia','17','Centro','Balneário Camboriú','SC','88340000','candidato7@exemplo.invalid','3ª Série','Chapecó',1,0,0),
('Henrique Protótipo Dias','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001096','51026136424','1990-09-18','Rua Fictícia','18','Centro','Itajaí','SC','88340000','candidato8@exemplo.invalid','3ª Série','Medianeira',2,1,1),
('Isabela Simulada Rocha','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001233','72939851850','1991-01-10','Rua Fictícia','19','Centro','Camboriú','SC','88340000','candidato9@exemplo.invalid','3ª Série','Camboriú',3,0,1),
('João Exemplar Nunes','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001370','65163354435','1992-02-11','Rua Fictícia','20','Centro','Balneário Camboriú','SC','88340000','candidato10@exemplo.invalid','3ª Série','Chapecó',4,0,0),
('Karina Teste Alves','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001507','63636187709','1993-03-12','Rua Fictícia','21','Centro','Itajaí','SC','88340000','candidato11@exemplo.invalid','Já concluiu','Medianeira',5,0,1),
('Lucas Fictício Pires','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001644','04129168437','1990-04-13','Rua Fictícia','22','Centro','Camboriú','SC','88340000','candidato12@exemplo.invalid','Já concluiu','Camboriú',6,1,1),
('Mariana Demo Farias','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001781','17393693357','1991-05-14','Rua Fictícia','23','Centro','Balneário Camboriú','SC','88340000','candidato13@exemplo.invalid','3ª Série','Chapecó',1,0,0),
('Nicolas Amostra Teles','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1001918','91768300209','1992-06-15','Rua Fictícia','24','Centro','Itajaí','SC','88340000','candidato14@exemplo.invalid','3ª Série','Medianeira',2,0,1),
('Olívia Modelo Prado','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1002055','96761639612','1993-07-16','Rua Fictícia','25','Centro','Camboriú','SC','88340000','candidato15@exemplo.invalid','3ª Série','Camboriú',3,0,1),
('Pedro Simulado Lopes','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1002192','03463849829','1990-08-17','Rua Fictícia','26','Centro','Balneário Camboriú','SC','88340000','candidato16@exemplo.invalid','3ª Série','Chapecó',4,1,0),
('Rafaela Exemplo Vaz','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1002329','10071085506','1991-09-18','Rua Fictícia','27','Centro','Itajaí','SC','88340000','candidato17@exemplo.invalid','Já concluiu','Medianeira',5,0,1),
('Samuel Teste Moura','$2y$10$Ary04dXIXWq9RX6M.QghduTP9MzobSraTz.s81ZqGMIi7e9/FLuxe','1002466','46855263764','1992-01-10','Rua Fictícia','28','Centro','Camboriú','SC','88340000','candidato18@exemplo.invalid','Já concluiu','Camboriú',6,0,1);

INSERT INTO responsaveis (candidato_id,tipo,nome,instrucao,idade,profissao) VALUES
(1,'pai','Responsável Fictício','Ensino Médio Completo',45,'Agricultor'),
(1,'mae','Responsável Fictícia','Ensino Superior Completo',43,'Professora');
