SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(45) NOT NULL,
  `email` varchar(100) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `data_nascimento` date NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('user','admin') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuarios` (`id`, `nome`, `email`, `telefone`, `data_nascimento`, `senha`, `tipo`) VALUES
(1, 'Administrador', 'admin@admin.com', '000000000', '2000-01-01', '$2b$10$nPQGfdXPix2eCaHOoThQZOXdtRWykbyxEWvVendaD//Br5mNyLZoC', 'admin'),
(2, 'Josiel ', 'josiel.lira01@gmail.com', '11960763871', '2004-04-15', '$2y$10$1CW3LJfu6ADZlavXdqeOMODsiiD2skPtkz9Q2Mrl4YfqnkJQa3IoG', 'user');

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD UNIQUE KEY `unique_telefone` (`telefone`);

ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;