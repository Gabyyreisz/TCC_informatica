DROP DATABASE IF EXISTS `bd_comunidade_pinhal`;
CREATE DATABASE `bd_comunidade_pinhal` ;
USE `bd_comunidade_pinhal`;

CREATE TABLE IF NOT EXISTS `categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`id`)
);

INSERT INTO `categoria` (`id`, `nome`) VALUES
	(1, 'Roupas'),
	(2, 'Eletrodomésticos'),
	(3, 'Alimentos'),
	(4, 'Móveis');

CREATE TABLE IF NOT EXISTS `detalhe_categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descricao` varchar(60) DEFAULT NULL,
  `fk_categoria_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_detalhe_categoria_2` (`fk_categoria_id`),
  CONSTRAINT `FK_detalhe_categoria_2` 
  FOREIGN KEY (`fk_categoria_id`) 
  REFERENCES `categoria` (`id`) ON DELETE CASCADE
);

INSERT INTO `detalhe_categoria` (`id`, `descricao`, `fk_categoria_id`) VALUES
	(1, 'Roupas de frio', 1),
	(2, 'Não Pereciveis', 3),
	(3, 'Cozinha', 2),
	(4, 'Cama', 4);

CREATE TABLE IF NOT EXISTS `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  `senha` varchar(50) DEFAULT NULL,
  `nivel_acesso` char(1) DEFAULT 'U',
  `situacao` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`)
);

INSERT INTO `usuario` 
(`nome`, `email`, `senha`, `nivel_acesso`, `situacao`) VALUES	
('Lana', 'lana@gmail.com', SHA1('123'), 'A', 1),
('Gaby', 'gabi@gmail.com', SHA1('123'), 'I', 1),
('Gabriel', 'gabriel@gmail.com', SHA1('123'), 'U', 0),
('Lucas', 'lucas@gmail.com', SHA1('123'), 'U', 0);

CREATE TABLE IF NOT EXISTS `instituicao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cnpj_cpf` varchar(18) NOT NULL,
  `ie_rg` varchar(20) DEFAULT NULL,
  `razao_social` varchar(60) DEFAULT NULL,
  `nome_fantasia` varchar(60) DEFAULT NULL,
  `endereco` varchar(60) DEFAULT NULL,
  `bairro` varchar(40) DEFAULT NULL,
  `cidade` varchar(60) DEFAULT NULL,
  `estado` char(2) DEFAULT NULL,
  `cep` varchar(10) DEFAULT NULL,
  `telefone` varchar(30) DEFAULT NULL,
  `contato` varchar(60) DEFAULT NULL,
  `site` varchar(60) DEFAULT NULL,
  `logo_foto` varchar(255) DEFAULT NULL,
  `quem_somos` text DEFAULT NULL,
  `fk_usuario_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_instituicao_usuario` (`fk_usuario_id`),
  CONSTRAINT `FK_instituicao_usuario` FOREIGN KEY (`fk_usuario_id`) 
  REFERENCES `usuario` (`id`) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS `doacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `titulo` varchar(100),
  `texto` TEXT,
  `data_doacao` datetime DEFAULT CURRENT_TIMESTAMP(),
  `tipo` char(1) DEFAULT NULL,
  `anonimo` char(1) DEFAULT 'N',
  `fk_usuario_id` int(11) DEFAULT NULL,
  `fk_detalhe_categoria_id` int(11) DEFAULT NULL,
  `foto` VARCHAR(255),
  `situacao` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `FK_doacao_usuario` (`fk_usuario_id`),
  KEY `FK_doacao_detcat` (`fk_detalhe_categoria_id`),
  CONSTRAINT `FK_doacao_usuario` FOREIGN KEY (`fk_usuario_id`) 
  REFERENCES `usuario` (`id`) ON DELETE CASCADE,
  CONSTRAINT `FK_doacao_detcat` FOREIGN KEY (`fk_detalhe_categoria_id`) 
  REFERENCES `detalhe_categoria` (`id`) ON DELETE CASCADE
);

-- crie doações em pares
INSERT INTO `doacao` (`id`, `titulo`, `texto`, `data_doacao`, `tipo`, `anonimo`, `fk_usuario_id`, `fk_detalhe_categoria_id`, `foto`, `situacao`) VALUES
	(1, 'Roupas Infantis em Ótimo Estado', 'Lote de roupas infantis tamanhos 2 a 6 anos, incluindo casacos, calças, vestidos e camisetas. Todas as peças estão em excelente estado de conservação e foram pouco usadas.', '2025-06-25 22:20:31', 'B', 'N', 3, 1, 'roupas.jpg', 1),
	(2, 'Cestas Básicas Completas', '10 cestas básicas completas com arroz, feijão, óleo, açúcar, sal, macarrão e outros itens essenciais. Válidos por mais 6 meses. Ideal para famílias em situação de vulnerabilidade.', '2025-06-25 22:21:25', 'B', 'N', 2, 2, 'cesta.jpg', 1),
	(3, 'Coleção de Livros Didáticos', 'Mais de 50 livros didáticos do ensino fundamental e médio, incluindo matemática, português, ciências e história. Todos em bom estado, alguns com anotações a lápis.', '2025-06-25 22:24:13', 'B', 'N', 4, 2, 'livros.jpg', 1),
	(4, 'Mesa e Cadeiras de Madeira', 'Mesa redonda de madeira maciça com 4 cadeiras. Perfeita para uma família pequena. Apenas alguns riscos superficiais, mas muito resistente e funcional.', '2025-06-25 22:26:00', 'B', 'N', 4, 3, 'mesa.jpg', 1);

CREATE TABLE IF NOT EXISTS `fotos_doacao` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `foto` varchar(255) DEFAULT NULL,
  `fk_doacao_id` int(11) DEFAULT NULL,
  `situacao` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`id`),
  KEY `FK_fotosdoacao_doacao` (`fk_doacao_id`),
  CONSTRAINT `FK_fotosdoacao_doacao` FOREIGN KEY (`fk_doacao_id`) 
  REFERENCES `doacao` (`id`) ON DELETE CASCADE
);


	