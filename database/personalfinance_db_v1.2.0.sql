-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/11/2026 às 00:04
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
-- Banco de dados: `personalfinance_db`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `type`, `created_at`, `updated_at`) VALUES
(1, 1, 'Salário', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(2, 1, 'Investimentos', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(3, 1, 'Freelance', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(4, 1, 'Vendas', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(5, 1, 'Rendimentos', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(6, 1, 'Outras Receitas', 'income', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(7, 1, 'Alimentação', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(8, 1, 'Moradia', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(9, 1, 'Transporte', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(10, 1, 'Lazer', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(11, 1, 'Saúde', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(12, 1, 'Educação', 'expense', '2026-11-29 22:05:07', '2026-11-29 22:05:07'),
(13, 2, 'Salário', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(14, 2, 'Investimentos', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(15, 2, 'Freelance', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(16, 2, 'Vendas', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(17, 2, 'Rendimentos', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(18, 2, 'Outras Receitas', 'income', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(19, 2, 'Alimentação', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(20, 2, 'Moradia', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(21, 2, 'Transporte', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(22, 2, 'Lazer', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(23, 2, 'Saúde', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(24, 2, 'Educação', 'expense', '2026-11-29 22:06:45', '2026-11-29 22:06:45'),
(25, 3, 'Salário', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(26, 3, 'Investimentos', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(27, 3, 'Freelance', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(28, 3, 'Vendas', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(29, 3, 'Rendimentos', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(30, 3, 'Outras Receitas', 'income', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(31, 3, 'Alimentação', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(32, 3, 'Moradia', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(33, 3, 'Transporte', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(34, 3, 'Lazer', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(35, 3, 'Saúde', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59'),
(36, 3, 'Educação', 'expense', '2026-11-29 22:41:59', '2026-11-29 22:41:59');

-- --------------------------------------------------------

--
-- Estrutura para tabela `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `expenses`
--

INSERT INTO `expenses` (`id`, `user_id`, `category_id`, `amount`, `description`, `created_at`, `updated_at`) VALUES
(2, 2, 19, 1, '', '2026-11-29 22:38:05', '2026-11-29 22:41:05'),
(3, 2, 22, 1, '', '2026-11-29 22:38:40', '2026-11-29 22:41:08'),
(4, 2, 22, 50, '', '2026-11-29 22:41:17', '2026-11-29 22:41:17'),
(5, 3, 31, 1000, '', '2026-11-29 22:42:30', '2026-11-29 22:42:45');

-- --------------------------------------------------------

--
-- Estrutura para tabela `incomes`
--

CREATE TABLE `incomes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL DEFAULT 0,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `incomes`
--

INSERT INTO `incomes` (`id`, `user_id`, `category_id`, `amount`, `description`, `created_at`, `updated_at`) VALUES
(3, 2, 15, 300, '', '2026-11-29 22:28:26', '2026-11-29 22:37:52'),
(4, 3, 25, 1000, '', '2026-11-29 22:42:14', '2026-11-29 22:42:14');

-- --------------------------------------------------------

--
-- Estrutura para tabela `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `currency` varchar(10) DEFAULT 'none'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`, `created_at`, `updated_at`, `currency`) VALUES
(1, 'agi', 'agi@gmail.com', '$2y$10$fmN0e31414Sxf3dVBBrIRO62V9mGFhG96U2Rk5h4tG61yZxK7/FLa', 0, '2026-11-29 22:05:07', '2026-11-29 22:05:14', 'mzn'),
(2, 'joao', 'joao@gmail.com', '$2y$10$qqf/Fzn6619NXnFaZYUwguTtbpdx0TJjvxCj7LImbgrgTeFNBKeAe', 0, '2026-11-29 22:06:45', '2026-11-29 22:13:36', 'usd'),
(3, 'Ines', 'ines@gmail.com', '$2y$10$Dn845zcGRyAY1OPQSEV3C.44T3ZJjSNGSIxSC28ourgO7QNhED6ei', 0, '2026-11-29 22:41:59', '2026-11-29 23:03:19', 'mzn');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `incomes`
--
ALTER TABLE `incomes`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT de tabela `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `incomes`
--
ALTER TABLE `incomes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
