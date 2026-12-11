-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 11-Dez-2026 às 17:58
-- Versão do servidor: 10.11.16-MariaDB
-- versão do PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de dados: `estagio_bd2`
--

-- --------------------------------------------------------

--
-- Estrutura da tabela `alojamento`
--

CREATE TABLE `alojamento` (
  `codAlojamento` int(9) NOT NULL,
  `codPostal` varchar(7) NOT NULL,
  `morada` varchar(70) NOT NULL,
  `NIF` int(9) NOT NULL,
  `donoAlojamento` int(9) NOT NULL,
  `nomeAlojamento` varchar(40) NOT NULL,
  `dataAdicao` date NOT NULL,
  `precoNoite` decimal(10,2) NOT NULL,
  `limitePessoas` int(3) NOT NULL,
  `tel` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nRegisto` varchar(50) NOT NULL,
  `sobreFooter` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `avaliacao`
--

CREATE TABLE `avaliacao` (
  `codUtilizador` int(9) DEFAULT NULL,
  `nota` decimal(2,1) NOT NULL,
  `conteudo` mediumtext NOT NULL,
  `codAvaliacao` int(11) NOT NULL,
  `codReserva` int(9) DEFAULT NULL,
  `dataEnvio` datetime NOT NULL,
  `visibilidade` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `comodidade`
--

CREATE TABLE `comodidade` (
  `codComodidade` int(11) NOT NULL,
  `codComodo` int(9) DEFAULT NULL,
  `nomeComodidade` varchar(40) NOT NULL,
  `iconeComodidade` varchar(20) NOT NULL DEFAULT 'shirt',
  `codAlojamento` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `comodo`
--

CREATE TABLE `comodo` (
  `codComodo` int(9) NOT NULL,
  `codAlojamento` int(9) NOT NULL,
  `nomeComodo` varchar(30) NOT NULL,
  `sobreComodo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `contacto`
--

CREATE TABLE `contacto` (
  `codMensagem` int(9) NOT NULL,
  `codUtilizador` int(9) NOT NULL,
  `mensagem` varchar(8000) NOT NULL,
  `dataEnvio` datetime NOT NULL,
  `codAlojamento` int(9) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `imagem`
--

CREATE TABLE `imagem` (
  `codImagem` int(9) NOT NULL,
  `caminho` varchar(255) NOT NULL,
  `nomeOriginal` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `imagemassociacao`
--

CREATE TABLE `imagemassociacao` (
  `idAssociacao` int(11) NOT NULL,
  `codImagem` int(11) NOT NULL,
  `codAlojamento` int(11) NOT NULL,
  `idSecao` int(11) NOT NULL,
  `ordem` int(11) NOT NULL DEFAULT 0,
  `destaque` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `reserva`
--

CREATE TABLE `reserva` (
  `codReserva` int(11) NOT NULL,
  `codUtilizador` int(9) NOT NULL,
  `codAlojamento` int(9) NOT NULL,
  `checkIn` date NOT NULL,
  `checkOut` date NOT NULL,
  `dataReserva` datetime NOT NULL,
  `precoTotal` decimal(10,2) DEFAULT NULL,
  `estadoReserva` enum('Pendente','Aceite','Recusada','Bloqueado') NOT NULL DEFAULT 'Pendente',
  `numeroAdultos` int(3) DEFAULT 0,
  `numeroCriancas` int(3) DEFAULT 0,
  `numeroBebes` int(3) DEFAULT 0,
  `ativo` bit(1) NOT NULL DEFAULT b'1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `secao`
--

CREATE TABLE `secao` (
  `idSecao` int(11) NOT NULL,
  `nomeSecao` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `tokensessao`
--

CREATE TABLE `tokensessao` (
  `idToken` int(11) NOT NULL,
  `codUtilizador` int(11) NOT NULL,
  `selector` char(24) NOT NULL,
  `validatorHash` char(64) NOT NULL,
  `expira` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estrutura da tabela `utilizador`
--

CREATE TABLE `utilizador` (
  `codUtilizador` int(9) NOT NULL,
  `nomeUtilizador` varchar(100) DEFAULT NULL,
  `emailUtilizador` varchar(100) DEFAULT NULL,
  `palavraPasse` varchar(255) DEFAULT NULL,
  `paisOrigem` varchar(50) NOT NULL,
  `admin` bit(1) NOT NULL DEFAULT b'0',
  `ban` bit(1) NOT NULL DEFAULT b'0',
  `dataCriacao` date NOT NULL DEFAULT '2026-11-12'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices para tabela `alojamento`
--
ALTER TABLE `alojamento`
  ADD PRIMARY KEY (`codAlojamento`),
  ADD KEY `donoAlojamento` (`donoAlojamento`);

--
-- Índices para tabela `avaliacao`
--
ALTER TABLE `avaliacao`
  ADD PRIMARY KEY (`codAvaliacao`),
  ADD KEY `codUtilizador` (`codUtilizador`),
  ADD KEY `codReserva` (`codReserva`);

--
-- Índices para tabela `comodidade`
--
ALTER TABLE `comodidade`
  ADD PRIMARY KEY (`codComodidade`),
  ADD KEY `codComodo` (`codComodo`),
  ADD KEY `fk_comodidade_alojamento` (`codAlojamento`);

--
-- Índices para tabela `comodo`
--
ALTER TABLE `comodo`
  ADD PRIMARY KEY (`codComodo`),
  ADD KEY `codAlojamento` (`codAlojamento`);

--
-- Índices para tabela `contacto`
--
ALTER TABLE `contacto`
  ADD PRIMARY KEY (`codMensagem`),
  ADD KEY `codUtilizador` (`codUtilizador`),
  ADD KEY `fk_contacto_alojamento` (`codAlojamento`);

--
-- Índices para tabela `imagem`
--
ALTER TABLE `imagem`
  ADD PRIMARY KEY (`codImagem`);

--
-- Índices para tabela `imagemassociacao`
--
ALTER TABLE `imagemassociacao`
  ADD PRIMARY KEY (`idAssociacao`),
  ADD UNIQUE KEY `unica_associacao` (`codImagem`,`codAlojamento`,`idSecao`),
  ADD KEY `fk_assoc_secao` (`idSecao`),
  ADD KEY `idx_conteudo` (`codAlojamento`,`idSecao`,`ordem`);

--
-- Índices para tabela `reserva`
--
ALTER TABLE `reserva`
  ADD PRIMARY KEY (`codReserva`),
  ADD KEY `codUtilizador` (`codUtilizador`),
  ADD KEY `codAlojamento` (`codAlojamento`);

--
-- Índices para tabela `secao`
--
ALTER TABLE `secao`
  ADD PRIMARY KEY (`idSecao`),
  ADD UNIQUE KEY `unica_nomeSecao` (`nomeSecao`);

--
-- Índices para tabela `tokensessao`
--
ALTER TABLE `tokensessao`
  ADD PRIMARY KEY (`idToken`),
  ADD UNIQUE KEY `selector` (`selector`),
  ADD KEY `idUtilizador` (`codUtilizador`);

--
-- Índices para tabela `utilizador`
--
ALTER TABLE `utilizador`
  ADD PRIMARY KEY (`codUtilizador`),
  ADD UNIQUE KEY `uq_email` (`emailUtilizador`),
  ADD UNIQUE KEY `uq_nome` (`nomeUtilizador`);

--
-- AUTO_INCREMENT de tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `alojamento`
--
ALTER TABLE `alojamento`
  MODIFY `codAlojamento` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `avaliacao`
--
ALTER TABLE `avaliacao`
  MODIFY `codAvaliacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `comodidade`
--
ALTER TABLE `comodidade`
  MODIFY `codComodidade` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `comodo`
--
ALTER TABLE `comodo`
  MODIFY `codComodo` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `contacto`
--
ALTER TABLE `contacto`
  MODIFY `codMensagem` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `imagem`
--
ALTER TABLE `imagem`
  MODIFY `codImagem` int(9) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `imagemassociacao`
--
ALTER TABLE `imagemassociacao`
  MODIFY `idAssociacao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `reserva`
--
ALTER TABLE `reserva`
  MODIFY `codReserva` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `secao`
--
ALTER TABLE `secao`
  MODIFY `idSecao` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `tokensessao`
--
ALTER TABLE `tokensessao`
  MODIFY `idToken` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `utilizador`
--
ALTER TABLE `utilizador`
  MODIFY `codUtilizador` int(9) NOT NULL AUTO_INCREMENT;

--
-- Restrições para despejos de tabelas
--

--
-- Limitadores para a tabela `alojamento`
--
ALTER TABLE `alojamento`
  ADD CONSTRAINT `alojamento_ibfk_1` FOREIGN KEY (`donoAlojamento`) REFERENCES `utilizador` (`codUtilizador`);

--
-- Limitadores para a tabela `avaliacao`
--
ALTER TABLE `avaliacao`
  ADD CONSTRAINT `avaliacao_ibfk_2` FOREIGN KEY (`codUtilizador`) REFERENCES `utilizador` (`codUtilizador`),
  ADD CONSTRAINT `avaliacao_ibfk_3` FOREIGN KEY (`codReserva`) REFERENCES `reserva` (`codReserva`);

--
-- Limitadores para a tabela `comodo`
--
ALTER TABLE `comodo`
  ADD CONSTRAINT `comodo_ibfk_1` FOREIGN KEY (`codAlojamento`) REFERENCES `alojamento` (`codAlojamento`);

--
-- Limitadores para a tabela `contacto`
--
ALTER TABLE `contacto`
  ADD CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`codUtilizador`) REFERENCES `utilizador` (`codUtilizador`),
  ADD CONSTRAINT `fk_contacto_alojamento` FOREIGN KEY (`codAlojamento`) REFERENCES `alojamento` (`codAlojamento`);

--
-- Limitadores para a tabela `imagemassociacao`
--
ALTER TABLE `imagemassociacao`
  ADD CONSTRAINT `fk_assoc_alojamento` FOREIGN KEY (`codAlojamento`) REFERENCES `alojamento` (`codAlojamento`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assoc_imagem` FOREIGN KEY (`codImagem`) REFERENCES `imagem` (`codImagem`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_assoc_secao` FOREIGN KEY (`idSecao`) REFERENCES `secao` (`idSecao`) ON DELETE CASCADE;

--
-- Limitadores para a tabela `reserva`
--
ALTER TABLE `reserva`
  ADD CONSTRAINT `reserva_ibfk_1` FOREIGN KEY (`codUtilizador`) REFERENCES `utilizador` (`codUtilizador`),
  ADD CONSTRAINT `reserva_ibfk_2` FOREIGN KEY (`codAlojamento`) REFERENCES `alojamento` (`codAlojamento`);

--
-- Limitadores para a tabela `tokensessao`
--
ALTER TABLE `tokensessao`
  ADD CONSTRAINT `tokensessao_ibfk_1` FOREIGN KEY (`codUtilizador`) REFERENCES `utilizador` (`codUtilizador`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
