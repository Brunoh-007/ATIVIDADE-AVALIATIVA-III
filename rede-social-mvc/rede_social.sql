- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 15/06/2026 às 01:18
-- Versão do servidor: 8.4.3
-- Versão do PHP: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Banco de dados: `rede_social`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int NOT NULL,
  `post_id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `conteudo` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `comentarios`
--

INSERT INTO `comentarios` (`id`, `post_id`, `usuario_id`, `conteudo`, `created_at`) VALUES
(1, 2, 1, 'aaa', '2026-06-14 22:14:17'),
(2, 2, 1, 'aa', '2026-06-14 22:15:00'),
(3, 1, 1, 'aa', '2026-06-14 22:15:15'),
(4, 2, 1, 'raer', '2026-06-14 22:17:58'),
(5, 1, 1, 'ea', '2026-06-14 22:18:27'),
(6, 2, 1, 'fefrae', '2026-06-14 22:18:34'),
(7, 2, 1, 'aaa', '2026-06-14 22:25:04'),
(8, 1, 1, 'arfe', '2026-06-14 22:25:17'),
(9, 3, 2, 'eu que sou pai', '2026-06-14 22:27:18'),
(10, 3, 2, 'e nada', '2026-06-14 22:27:27'),
(11, 3, 2, 'eu que sou filho', '2026-06-14 22:44:03'),
(12, 3, 3, 'are', '2026-06-14 23:39:38'),
(13, 2, 3, 'afewzsawe', '2026-06-14 23:39:43');

-- --------------------------------------------------------

--
-- Estrutura para tabela `curtidas`
--

CREATE TABLE `curtidas` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `post_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `curtidas`
--

INSERT INTO `curtidas` (`id`, `usuario_id`, `post_id`) VALUES
(2, 1, 1),
(3, 2, 2),
(4, 2, 1),
(6, 1, 2),
(7, 1, 3),
(8, 2, 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `usuario_id` int NOT NULL,
  `conteudo` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `posts`
--

INSERT INTO `posts` (`id`, `usuario_id`, `conteudo`, `created_at`) VALUES
(1, 1, 'Sou o todo poderoso Admin e estou testando essa bagaça.', '2026-06-13 20:53:28'),
(2, 2, 'Bruno aqui testando', '2026-06-13 20:55:01'),
(3, 1, 'sou foda', '2026-06-14 22:26:10'),
(4, 3, 'testando', '2026-06-14 23:39:50');

-- --------------------------------------------------------

--
-- Estrutura para tabela `seguidores`
--

CREATE TABLE `seguidores` (
  `id` int NOT NULL,
  `seguidor_id` int NOT NULL,
  `seguindo_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `seguidores`
--

INSERT INTO `seguidores` (`id`, `seguidor_id`, `seguindo_id`) VALUES
(4, 2, 1),
(5, 1, 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int NOT NULL,
  `nome` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `data_nascimento` date NOT NULL,
  `genero` varchar(20) NOT NULL,
  `foto` varchar(255) DEFAULT 'padrao.png',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `bio` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `username`, `email`, `senha`, `data_nascimento`, `genero`, `foto`, `created_at`, `bio`) VALUES
(1, 'admin', 'admin_user', 'admin@gmail.com', '$2y$10$MAeapBjZ2fZHEwbtKQajpu3I0fJHiioyUf4rfBYV/4a.Cs4OUu9Ri', '2005-12-21', 'Masculino', 'padrao.png', '2026-06-13 00:30:42', 'Elemento cara de pau'),
(2, 'Bruno Barbosa', 'Bruno_barbosa', 'bruno@gmail.com', '$2y$10$KM05GS6QIkjg/ZWecnJoz.79bzQiM0eGHBNRCroqKow0Z1HPT2SX6', '2005-12-21', 'Masculino', '6a2dc41106962.png', '2026-06-13 20:54:37', 'i'),
(3, 'pedro', 'pedro', 'pedro@gmail.com', '$2y$10$EldwlCV7GVsU/EZjO/9cL.e96YMz8fhkMwO9EurHvXtmlm.aUv1cW', '2004-05-22', 'Masculino', 'padrao.png', '2026-06-14 23:38:50', NULL);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `curtidas`
--
ALTER TABLE `curtidas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `post_id` (`post_id`);

--
-- Índices de tabela `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `seguidores`
--
ALTER TABLE `seguidores`
  ADD PRIMARY KEY (`id`),
  ADD KEY `seguidor_id` (`seguidor_id`),
  ADD KEY `seguindo_id` (`seguindo_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de tabela `curtidas`
--
ALTER TABLE `curtidas`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de tabela `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `seguidores`
--
ALTER TABLE `seguidores`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `comentarios`
--
ALTER TABLE `comentarios`
  ADD CONSTRAINT `comentarios_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comentarios_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `curtidas`
--
ALTER TABLE `curtidas`
  ADD CONSTRAINT `curtidas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `curtidas_ibfk_2` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `seguidores`
--
ALTER TABLE `seguidores`
  ADD CONSTRAINT `seguidores_ibfk_1` FOREIGN KEY (`seguidor_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `seguidores_ibfk_2` FOREIGN KEY (`seguindo_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;
COMMIT;