CREATE DATABASE IF NOT EXISTS `bd_comunidade_pinhal` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `bd_comunidade_pinhal`;

CREATE TABLE IF NOT EXISTS `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(60) DEFAULT NULL,
  `email` varchar(60) DEFAULT NULL,
  `senha` varchar(50) DEFAULT NULL,
  `nivel_acesso` char(1) DEFAULT NULL,
  `situacao` tinyint(1) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Copiando dados para a tabela bd_comunidade_pinhal.usuario: ~3 rows (aproximadamente)
INSERT INTO `usuario` (`id`, `nome`, `email`, `senha`, `nivel_acesso`, `situacao`) VALUES
	(1, 'Lana', 'lanagabrielidasilva@gmail.com', '123456', '1', 1),
	(2, 'gaby', 'gabikkk.@gmail.com', '1234567', '1', 1),
	(3, 'gabriel', 'gabriel@gmail.com', '12345', '1', 1);