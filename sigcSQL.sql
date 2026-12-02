-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql112.infinityfree.com
-- Tempo de geração: 02/12/2026 às 12:33
-- Versão do servidor: 11.4.14-MariaDB
-- Versão do PHP: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `if0_42392227_sigc`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administrador`
--

CREATE TABLE `administrador` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tema` varchar(30) DEFAULT 'verdeEscuro'
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `administrador`
--

INSERT INTO `administrador` (`id`, `nome`, `usuario`, `senha`, `tema`) VALUES
(24, 'Luiz Felipe Ferrioli Leges', 'luizfelipeferriolileges9@gmail.com', '$2y$12$Hhfx9QpDWtiEHbvTmLfvZeCKTEmJ9T8qe339eTlKyzsByTtwZ3fGu', 'verdeEscuro'),
(12, 'Luiz Felipe Ferrioli Leges', 'luiz.04825@aluno.iffar.edu.br', '$2y$12$/SDini/G9KAAgf1Lts9UBu7YsKA6NO3Wm.lHZZE2VKAqnTazaxEeO', 'azulEscuro'),
(20, 'Juliana Antunes', 'julyanacomaru@gmail.com', '$2y$10$hs5hWtRr8Cg7zGDXSo7PgOkCHfrdD7yUgFMa3MFHXRfMCr1sDNTem', 'rosaClaro'),
(26, 'Professor Luiz Rafael', 'Rafael', '$2y$12$x7Ap4uEvpPaUqc1LN8dr8OGJnNm2e1U7vRfXnutPEIz3TKhuzgPey', 'verdeEscuro');

-- --------------------------------------------------------

--
-- Estrutura para tabela `aluno`
--

CREATE TABLE `aluno` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `nome_guerra` varchar(100) DEFAULT NULL,
  `estagiando` tinyint(1) DEFAULT NULL,
  `monitor` tinyint(1) DEFAULT NULL,
  `graduacao` varchar(50) DEFAULT NULL,
  `numero` int(11) DEFAULT NULL,
  `nota_provao` decimal(5,2) DEFAULT NULL,
  `id_pelotao` int(11) DEFAULT NULL,
  `arquivado` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `aluno`
--

INSERT INTO `aluno` (`id`, `nome`, `nome_guerra`, `estagiando`, `monitor`, `graduacao`, `numero`, `nota_provao`, `id_pelotao`, `arquivado`) VALUES
(87, 'Pedro Munhoz Santos ', 'MUNHOZ', 0, 0, 'Soldado', 117, NULL, 2, 0),
(85, 'Matheus dos Santos Vizzotto', 'Matheus', 0, 1, 'Soldado', 34, NULL, 1, 0),
(84, 'Gabriel Rios de Morais Souza', 'Rios', 1, 0, 'Soldado', 33, NULL, 1, 0),
(83, 'Murilo Belinaso Girardi', 'Girardi', 1, 1, 'Soldado', 32, NULL, 1, 0),
(82, 'Heitor Vicente Knierim', 'Vicente', 0, 0, 'Soldado', 115, NULL, 2, 0),
(81, 'Miguel Dalcanales Martins', 'Martins', 0, 0, 'Soldado', 114, NULL, 2, 0),
(80, 'Leticia Silva Torres', 'Torres', 0, 1, '1Âº Sargento', 20, NULL, 1, 0),
(79, 'Henzo Thiago Abadi Francisco', 'Francisco', 0, 0, 'Soldado', 110, NULL, 2, 0),
(78, 'Suellen Vargas Telles', 'Telles', 0, 0, 'Soldado', 19, NULL, 1, 0),
(77, 'Maria Eduarda Gutierres Fontela', 'Fontela', 0, 0, 'Soldado', 109, NULL, 2, 0),
(76, 'Theodoro Augustu Figueiredo Felix', 'Figueiredo', 0, 0, 'Soldado', 108, NULL, 2, 0),
(75, 'Laura do Canto Osorio', 'Do Canto', 0, 0, 'Soldado', 12, NULL, 1, 0),
(74, 'Maria Eduarda Dallosto', 'Dallosto', 1, 1, 'Soldado', 10, NULL, 1, 0),
(73, 'Carlos Miguel Medeiros Paim', 'Paim', 0, 0, 'Soldado', 106, NULL, 2, 0),
(72, 'Enzo Vinicius Paz Estivanin Jacques', 'Estivanin', 0, 0, 'Soldado', 9, NULL, 1, 0),
(71, 'Sophia Muller Farias', 'Farias', 0, 0, 'Soldado', 105, NULL, 2, 0),
(70, 'KauÃ£ GonÃ§alves Baigorra', 'GonÃ§alves', 0, 1, 'Soldado', 6, NULL, 1, 0),
(69, 'Henrique Flores Requiel', 'Flores', 0, 0, 'Soldado', 102, NULL, 2, 0),
(68, 'Beatris Borda Medeiros', 'Borda', 1, 0, 'Soldado', 5, NULL, 1, 0),
(67, 'JoÃ£o Ignacio Behenck Pinto', 'Behenck', 0, 0, 'Soldado', 101, NULL, 2, 0),
(66, 'Pedro Augusto Lopes Maidana', 'Maidana', 1, 0, 'Soldado', 4, NULL, 1, 0),
(61, 'Juliana Ferrioli Leges', 'Juliana Leges', 0, 0, '2Âº Sargento', 417, NULL, 5, 0),
(65, 'Jancarlo Jalowitzki Kasper', 'Kasper', 1, 1, '2Âº Sargento', 2, NULL, 1, 0),
(145, 'Kassiano de Freitas Felix', 'Kassiano', 1, 1, '3Âº Sargento', 1, NULL, 1, 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `definicoes`
--

CREATE TABLE `definicoes` (
  `valorPadraoMensalidade` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `definicoes`
--

INSERT INTO `definicoes` (`valorPadraoMensalidade`) VALUES
(150),
(150);

-- --------------------------------------------------------

--
-- Estrutura para tabela `mensalidade`
--

CREATE TABLE `mensalidade` (
  `id` int(11) NOT NULL,
  `id_aluno` int(11) NOT NULL,
  `valor_base` decimal(10,2) NOT NULL,
  `valor_pago` decimal(10,2) NOT NULL,
  `data_pagamento` date NOT NULL,
  `observacao` text DEFAULT NULL,
  `metodo_pagamento` enum('Dinheiro','PIX','Cartão','Transferência') NOT NULL,
  `arquivado` tinyint(1) DEFAULT 0,
  `atrasado` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `mensalidade`
--

INSERT INTO `mensalidade` (`id`, `id_aluno`, `valor_base`, `valor_pago`, `data_pagamento`, `observacao`, `metodo_pagamento`, `arquivado`, `atrasado`) VALUES
(91, 144, '150.00', '160.00', '2026-10-29', 'teste', 'Dinheiro', 0, 1);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pelotao`
--

CREATE TABLE `pelotao` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `quantia_alunos` int(11) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pelotao`
--

INSERT INTO `pelotao` (`id`, `nome`, `quantia_alunos`) VALUES
(1, 'Cobra', 0),
(2, 'Águia', 0),
(3, 'Tigre', 0),
(4, 'Leão', 0),
(5, 'Falcão', 0);

-- --------------------------------------------------------

--
-- Estrutura para tabela `responsavel`
--

CREATE TABLE `responsavel` (
  `id` int(11) NOT NULL,
  `telefone` varchar(20) DEFAULT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `id_aluno` int(11) DEFAULT NULL,
  `arquivado` tinyint(1) DEFAULT 0
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `responsavel`
--

INSERT INTO `responsavel` (`id`, `telefone`, `nome`, `id_aluno`, `arquivado`) VALUES
(93, '(55) 98426-6607', 'Lauren Iriane Lopes Belinaso', 83, 0),
(92, '(55) 99615-5170', 'PatrÃ­cia Dalcanales da Silva', 81, 0),
(91, '(55) 99918-5074', 'Elisiane da Silva Torres', 80, 0),
(90, '(55) 99165-4273', 'Fabio Rosa Telles', 78, 0),
(89, '(55) 99220-4581', 'Diely de Oliveira Abadi', 79, 0),
(88, '(55) 99996-3414', 'Carlos Eduardo Castro Fontela', 77, 0),
(87, '(55) 99138-7979', 'Raphaelly Machado Felix', 76, 0),
(86, '(55) 99676-1285', 'Andreia Obes do Canto Osorio', 75, 0),
(85, '(55) 99608-6217', 'Everson Rene Cardoso Paim', 73, 0),
(84, '(55) 99990-5405', 'Fabia Padilha Dallosto', 74, 0),
(83, '(55) 99252-0808', 'Suzielen Paz Estivanin', 72, 0),
(82, '(55) 99161-5404', 'Erick Farias Gomes', 71, 0),
(81, '(55) 99901-4201', 'Paula Liane Reinoso GonÃ§alves', 70, 0),
(80, '(55) 99161-5402', 'Karen Crema Flores', 69, 0),
(79, '(55) 99734-2317', 'Lutiane Pereira Medeiros', 68, 0),
(78, '(55) 98108-4861', 'Daiane Behenck Pinto', 67, 0),
(74, '(55) 99954-2677', 'Anderson Leges', 83, 0),
(73, '(55) 99969-2800', 'Eliane Ferrioli Leges', 61, 0),
(77, '(55) 98451-8574', 'Maria Hilda da Silva Maidana', 66, 0),
(76, '(55) 99921-8759', 'Luciana MÃ¡rcia Jalowitski', 65, 0),
(94, '(55) 99607-9118', 'Carla Priscilla Rios de Morais', 84, 0),
(95, '(55) 99730-3745', 'Giovana dos Santos Vizzotto', 85, 0),
(96, '(55) 99909-0353', 'Fabiane Vicente ', 82, 0),
(97, '(55) 99628-9503', 'Maristela Munhoz Araujo', 87, 0),
(106, '(55) 99682-4557', 'Senhora Minha MamÃ£e', 145, 0);

--
-- Índices de tabelas apagadas
--

--
-- Índices de tabela `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- Índices de tabela `aluno`
--
ALTER TABLE `aluno`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pelotao` (`id_pelotao`);

--
-- Índices de tabela `mensalidade`
--
ALTER TABLE `mensalidade`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mensalidadeUnicaPorAluno` (`id_aluno`,`data_pagamento`),
  ADD KEY `id_aluno` (`id_aluno`);

--
-- Índices de tabela `pelotao`
--
ALTER TABLE `pelotao`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `responsavel`
--
ALTER TABLE `responsavel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_aluno` (`id_aluno`);

--
-- AUTO_INCREMENT de tabelas apagadas
--

--
-- AUTO_INCREMENT de tabela `administrador`
--
ALTER TABLE `administrador`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de tabela `aluno`
--
ALTER TABLE `aluno`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT de tabela `mensalidade`
--
ALTER TABLE `mensalidade`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT de tabela `pelotao`
--
ALTER TABLE `pelotao`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `responsavel`
--
ALTER TABLE `responsavel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
