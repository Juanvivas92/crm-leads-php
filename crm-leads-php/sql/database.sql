CREATE DATABASE IF NOT EXISTS `crm_leads_demo` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `crm_leads_demo`;

CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(120) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'operator') NOT NULL DEFAULT 'operator',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE `leads` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `full_name` VARCHAR(120) NOT NULL,
  `company` VARCHAR(120) DEFAULT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `phone_whatsapp` VARCHAR(40) DEFAULT NULL,
  `source` VARCHAR(60) NOT NULL DEFAULT 'WhatsApp',
  `status` ENUM('Nuevo', 'Contactado', 'En seguimiento', 'Cerrado', 'Perdido') NOT NULL DEFAULT 'Nuevo',
  `estimated_value` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `next_followup` DATE DEFAULT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO `users` (`name`, `email`, `password_hash`, `role`) VALUES
('Operador Demo', 'demo@ops-portfolio.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO `leads` (`full_name`, `company`, `email`, `phone_whatsapp`, `source`, `status`, `estimated_value`, `next_followup`, `notes`) VALUES
('Carlos Mendoza', 'Distribuidora Andes', 'carlos@andes.example', '584141234567', 'LinkedIn', 'En seguimiento', 1200.00, CURDATE() + INTERVAL 1 DAY, 'Solicitó propuesta de soporte operativo mensual.'),
('María Gabriela Ruiz', 'Clínica Integral', 'mgruiz@clinica.example', '584247654321', 'WhatsApp', 'Nuevo', 650.00, CURDATE(), 'Pidió información por mensaje directo.'),
('Andrés Paredes', 'Soluciones Logísticas', 'aparedes@logistica.example', '584129988776', 'Web Form', 'Contactado', 2500.00, CURDATE() + INTERVAL 3 DAY, 'Agendada llamada breve para revisar procesos.');