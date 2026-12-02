-- Tabelas do App Aqua (para MySQL Workbench / DBeaver / phpMyAdmin)
-- Copie e cole direto no editor SQL do seu cliente MySQL conectado no Railway

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS `usuarios` (
    `id`              INT AUTO_INCREMENT PRIMARY KEY,
    `nome`            VARCHAR(100) NOT NULL,
    `email`           VARCHAR(150) NOT NULL UNIQUE,
    `senha`           VARCHAR(255) NOT NULL,
    `criado_em`       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `avatar`          MEDIUMTEXT NULL,
    `banner`          MEDIUMTEXT NULL,
    `bio`             TEXT NULL,
    `cidade`          VARCHAR(100) NULL,
    `profissao`       VARCHAR(100) NULL,
    `website`         VARCHAR(150) NULL,
    `telefone`        VARCHAR(30) NULL,
    `data_nascimento` VARCHAR(10) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Tabela de leituras (histórico do dashboard)
CREATE TABLE IF NOT EXISTS `leituras` (
    `id`               INT AUTO_INCREMENT PRIMARY KEY,
    `usuario_id`       INT NOT NULL,
    `data_registro`    VARCHAR(10) NOT NULL,
    `categoria`        VARCHAR(30) NOT NULL,
    `leitura_anterior` DECIMAL(12,2) NOT NULL,
    `leitura_atual`    DECIMAL(12,2) NOT NULL,
    `consumo`          DECIMAL(12,2) NOT NULL,
    `valor_agua`       DECIMAL(12,2) NOT NULL,
    `valor_esgoto`     DECIMAL(12,2) NOT NULL,
    `valor_total`      DECIMAL(12,2) NOT NULL,
    `criado_em`        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`usuario_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
    INDEX `idx_leituras_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;