SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "-03:00";

--
-- Base de datos: `newlogin`
--
CREATE DATABASE IF NOT EXISTS `newlogin` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `newlogin`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `registronuevo`
--
CREATE TABLE IF NOT EXISTS `registronuevo` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `user` varchar(50) NOT NULL,
  `pass` varchar(255) NOT NULL,
  UNIQUE KEY `uk_email` (`email`),
  UNIQUE KEY `uk_user` (`user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos de prueba (Contraseña real: control123)
--
INSERT INTO `registronuevo` (`nombre`, `apellido`, `email`, `user`, `pass`) VALUES
('Usuario', 'De Prueba', 'prueba@correo.com', 'admin', '$2y$10$7rK.NFAm86W/Mca7v/Zsku7f6T6g9HwB9H0NnyO6Z6L2s5b3Wf9Wq')
ON DUPLICATE KEY UPDATE `user`=`user`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recuperar`
--
CREATE TABLE IF NOT EXISTS `recuperar` (
  `EMAIL` varchar(100) NOT NULL,
  `CLAVE_NUEVA` int(8) NOT NULL,
  `TOKEN` varchar(100) NOT NULL,
  `FECHA_ALTA` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`EMAIL`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;