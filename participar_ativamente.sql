-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 01/07/2026 às 22:52
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `participar_ativamente`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `newsletter_inscritos`
--

CREATE TABLE `newsletter_inscritos` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `data_inscricao` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `newsletter_inscritos`
--

INSERT INTO `newsletter_inscritos` (`id`, `email`, `data_inscricao`) VALUES
(0, 'rikelme.jesus@estudante.ifgoiano.edu.br', '0000-00-00 00:00:00'),
(0, 'rikelmeesxz@gmail.com', '0000-00-00 00:00:00'),
(0, 'oi@gmail.com', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Estrutura para tabela `ocorrencias`
--

CREATE TABLE `ocorrencias` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) NOT NULL,
  `tipo` varchar(100) NOT NULL,
  `cidade` varchar(100) NOT NULL,
  `bairro` varchar(100) NOT NULL,
  `rua` varchar(150) NOT NULL,
  `numero` varchar(20) DEFAULT NULL,
  `ponto_referencia` varchar(255) DEFAULT NULL,
  `descricao` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('Pendente','Em andamento','Resolvido') NOT NULL DEFAULT 'Pendente',
  `data_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `cep` varchar(20) DEFAULT NULL,
  `estado` varchar(2) DEFAULT NULL,
  `coordenadas` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `ocorrencias`
--

INSERT INTO `ocorrencias` (`id`, `titulo`, `tipo`, `cidade`, `bairro`, `rua`, `numero`, `ponto_referencia`, `descricao`, `foto`, `status`, `data_registro`, `cep`, `estado`, `coordenadas`) VALUES
(1, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:24:47', NULL, NULL, NULL),
(2, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:30:37', NULL, NULL, NULL),
(3, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:32:42', NULL, NULL, NULL),
(4, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:33:47', NULL, NULL, NULL),
(5, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:34:10', NULL, NULL, NULL),
(6, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:36:08', NULL, NULL, NULL),
(7, 'buraco', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', NULL, NULL, 'f', NULL, 'Pendente', '2026-07-01 16:36:09', NULL, NULL, NULL),
(8, 'lua', 'Infraestrutura', 'Posse', 'bela vista', 'Rua Mãe Naninha', '29', NULL, 'w', 'oc_6a457a2a1d7275.20614527.jpg', 'Pendente', '2026-07-01 17:35:54', NULL, NULL, NULL),
(9, 'vbh dfg', 'Iluminação Pública', 'Posse', 'bela vista', 'Rua Mãe Naninha', '29', NULL, 'bnvgh', 'oc_6a457cbf343ac1.10719566.jpg', 'Pendente', '2026-07-01 17:46:55', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `ocorrencias_midias`
--

CREATE TABLE `ocorrencias_midias` (
  `id` int(11) NOT NULL,
  `ocorrencia_id` int(11) NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  `tipo` enum('foto','video') NOT NULL,
  `data_envio` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `ocorrencias_midias`
--
ALTER TABLE `ocorrencias_midias`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ocorrencia_id` (`ocorrencia_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `ocorrencias`
--
ALTER TABLE `ocorrencias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de tabela `ocorrencias_midias`
--
ALTER TABLE `ocorrencias_midias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `ocorrencias_midias`
--
ALTER TABLE `ocorrencias_midias`
  ADD CONSTRAINT `ocorrencias_midias_ibfk_1` FOREIGN KEY (`ocorrencia_id`) REFERENCES `ocorrencias` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
