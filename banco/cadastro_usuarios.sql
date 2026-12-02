-- Banco de dados: cadastro_usuarios
-- SGBD: MariaDB (XAMPP) | Administração: phpMyAdmin

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE DATABASE IF NOT EXISTS `cadastro_usuarios`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `cadastro_usuarios`;


-- Tabela: usuarios

DROP TABLE IF EXISTS `usuarios`;

CREATE TABLE `usuarios` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `usuario` VARCHAR(50) NOT NULL,
  `senha_hash` VARCHAR(255) NOT NULL,
  `cpf` CHAR(11) NOT NULL,
  `data_nascimento` DATE NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `data_cadastro` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `usuario` (`usuario`),
  UNIQUE KEY `cpf` (`cpf`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- Tabela: produtos

DROP TABLE IF EXISTS `produtos`;

CREATE TABLE `produtos` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(100) NOT NULL,
  `preco` DECIMAL(10,2) NOT NULL,
  `imagem` VARCHAR(255) NOT NULL,
  `descricao` TEXT DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produtos` (`id`, `nome`, `preco`, `imagem`, `descricao`) VALUES
(1, 'Garrafa térmica Stanley', 27.50, 'img/garrafa.jpeg',
 'Garrafa térmica prática e resistente, ideal para acompanhar sua rotina em qualquer lugar. Produzida pela Stanley, ela combina durabilidade com um design moderno na cor azul marinho, garantindo estilo e funcionalidade.\n\nFabricada em aço inoxidável de alta qualidade, é perfeita para manter suas bebidas geladas ou quentes por mais tempo. Possui tampa com vedação segura, evitando vazamentos, e alça integrada que facilita o transporte no dia a dia, seja na academia, no trabalho, em viagens ou atividades ao ar livre.\n\nAlém disso, é livre de BPA, fácil de limpar e projetada para suportar o uso intenso, sendo uma excelente escolha para quem busca praticidade e longa vida útil.\n\nUma opção confiável para quem valoriza qualidade e desempenho em todos os momentos.'),
(2, 'Tenis Adidas', 245.50, 'img/tenis.jpg',
 'Tênis confortável e leve, ideal para o dia a dia e para a prática de atividades físicas.\n\nCom design moderno e solado antiderrapante, oferece boa aderência e amortecimento para o seu conforto.'),
(3, 'Fone de ouvido bluetooth', 80.00, 'img/fone_de_ouvido_bluetooth_airbuds.png',
 'Fone de ouvido bluetooth sem fio, prático para ouvir música, assistir vídeos e atender chamadas.\n\nCompacto e fácil de transportar, acompanha estojo de carregamento para você usar onde quiser.'),
(4, 'Teclado mecânico', 280.50, 'img/teclado.png',
 'Teclado mecânico com teclas de resposta rápida e ótima durabilidade, perfeito para trabalho e jogos.\n\nSua construção firme proporciona uma digitação precisa e confortável por longos períodos.'),
(5, 'Luminaria', 300.00, 'img/luminaria.jpg',
 'Luminária de design elegante que deixa o ambiente mais aconchegante e bem iluminado.\n\nIdeal para mesas de estudo, escritórios, quartos e salas de estar.'),
(6, 'Air fryer', 270.50, 'img/air_fryer.jpg',
 'Fritadeira elétrica sem óleo que prepara refeições mais saudáveis e crocantes com rapidez.\n\nPossui cesto antiaderente de fácil limpeza e controle de temperatura para diferentes receitas.');

ALTER TABLE `produtos` AUTO_INCREMENT = 7;
