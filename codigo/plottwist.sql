CREATE DATABASE IF NOT EXISTS `plottwist`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `plottwist`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `lista_itens`;
DROP TABLE IF EXISTS `listas`;
DROP TABLE IF EXISTS `episodios_assistidos`;
DROP TABLE IF EXISTS `denuncias`;
DROP TABLE IF EXISTS `conquistas_usuario`;
DROP TABLE IF EXISTS `catalogo_usuario`;
DROP TABLE IF EXISTS `amizades`;
DROP TABLE IF EXISTS `tokens_redefinicao`;
DROP TABLE IF EXISTS `auditoria`;
DROP TABLE IF EXISTS `configuracoes_sistema`;
DROP TABLE IF EXISTS `usuarios`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(60) NOT NULL,
  `nome` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `senha_hash` VARCHAR(255) NOT NULL,
  `data_nascimento` DATE NOT NULL,
  `cpf` VARCHAR(11) DEFAULT NULL,
  `genero` VARCHAR(40) DEFAULT NULL,
  `status_texto` VARCHAR(160) DEFAULT '',
  `bio` TEXT DEFAULT NULL,
  `avatar_url` VARCHAR(500) DEFAULT '',
  `banner_url` VARCHAR(500) DEFAULT '',
  `vitrine_json` LONGTEXT DEFAULT NULL,
  `is_admin` TINYINT(1) DEFAULT 0,
  `status_conta` ENUM('ativa', 'suspensa', 'banida', 'anonimizada') DEFAULT 'ativa',
  `session_version` INT UNSIGNED DEFAULT 1,
  `ultima_atividade` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ultimo_ip` VARCHAR(45) DEFAULT '',
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `tmdb_mirror_id` VARCHAR(64) DEFAULT NULL,
  `tmdb_mirror_pass_enc` TEXT DEFAULT NULL,
  `tmdb_session_id` VARCHAR(128) DEFAULT NULL,
  `tmdb_session_tipo` VARCHAR(20) DEFAULT 'guest',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usuarios_username` (`username`),
  UNIQUE KEY `uq_usuarios_email` (`email`),
  UNIQUE KEY `uq_usuarios_cpf` (`cpf`),
  UNIQUE KEY `uq_usuarios_tmdb_mirror_id` (`tmdb_mirror_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `configuracoes_sistema` (
  `chave` VARCHAR(80) NOT NULL,
  `valor` TEXT NOT NULL,
  PRIMARY KEY (`chave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `auditoria` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED DEFAULT NULL,
  `acao` VARCHAR(160) NOT NULL,
  `detalhes` TEXT DEFAULT NULL,
  `ip` VARCHAR(45) DEFAULT '',
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_auditoria_data` (`criado_em`),
  KEY `idx_auditoria_usuario` (`usuario_id`),
  CONSTRAINT `fk_auditoria_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tokens_redefinicao` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `token_hash` CHAR(64) NOT NULL,
  `expira_em` DATETIME NOT NULL,
  `usado` TINYINT(1) DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_tokens_hash` (`token_hash`),
  KEY `idx_tokens_usuario` (`usuario_id`),
  CONSTRAINT `fk_tokens_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `amizades` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `solicitante_id` INT UNSIGNED NOT NULL,
  `destinatario_id` INT UNSIGNED NOT NULL,
  `status` ENUM('pendente', 'aceita') NOT NULL,
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_amizade` (`solicitante_id`, `destinatario_id`),
  KEY `idx_amizades_destinatario` (`destinatario_id`),
  CONSTRAINT `fk_amizades_solicitante` FOREIGN KEY (`solicitante_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_amizades_destinatario` FOREIGN KEY (`destinatario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `catalogo_usuario` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `tmdb_id` INT UNSIGNED NOT NULL,
  `tipo_midia` ENUM('movie', 'tv') NOT NULL,
  `formato` ENUM('filme', 'serie', 'animacao', 'documentario') NOT NULL DEFAULT 'filme',
  `status` ENUM('assistindo', 'assistido', 'pretendo', 'reassistido', 'abandonado') NOT NULL,
  `favorito` TINYINT(1) DEFAULT 0,
  `nota` DECIMAL(3,1) DEFAULT NULL,
  `opiniao` TEXT DEFAULT NULL,
  `contem_spoiler` TINYINT(1) DEFAULT 0,
  `duracao_minutos` INT UNSIGNED DEFAULT 0,
  `classificacao_indicativa` TINYINT UNSIGNED DEFAULT 0,
  `generos` VARCHAR(255) DEFAULT '',
  `atualizado_em` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_catalogo` (`usuario_id`, `tmdb_id`, `tipo_midia`),
  KEY `idx_catalogo_usuario` (`usuario_id`, `status`),
  KEY `idx_catalogo_obra` (`tmdb_id`, `tipo_midia`),
  CONSTRAINT `fk_catalogo_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `conquistas_usuario` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `codigo` VARCHAR(60) NOT NULL,
  `titulo` VARCHAR(120) NOT NULL,
  `tipo` ENUM('medalha', 'namecard', 'banner') NOT NULL,
  `desbloqueada_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_conquista` (`usuario_id`, `codigo`),
  CONSTRAINT `fk_conquistas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `denuncias` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `denunciante_id` INT UNSIGNED NOT NULL,
  `tipo_alvo` ENUM('perfil', 'avaliacao') NOT NULL,
  `alvo_id` INT UNSIGNED NOT NULL,
  `motivo` TEXT NOT NULL,
  `status` ENUM('aberta', 'resolvida') NOT NULL DEFAULT 'aberta',
  `resolucao` VARCHAR(120) DEFAULT NULL,
  `criado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_denuncia` (`denunciante_id`, `tipo_alvo`, `alvo_id`),
  CONSTRAINT `fk_denuncias_denunciante` FOREIGN KEY (`denunciante_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `episodios_assistidos` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `tmdb_id` INT UNSIGNED NOT NULL,
  `temporada` SMALLINT UNSIGNED NOT NULL,
  `episodio` SMALLINT UNSIGNED NOT NULL,
  `duracao_minutos` SMALLINT UNSIGNED DEFAULT 0,
  `assistido_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_episodio` (`usuario_id`, `tmdb_id`, `temporada`, `episodio`),
  CONSTRAINT `fk_episodios_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `listas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `usuario_id` INT UNSIGNED NOT NULL,
  `titulo` VARCHAR(160) NOT NULL,
  `descricao` TEXT DEFAULT NULL,
  `copiada_de` VARCHAR(60) DEFAULT NULL,
  `token_compartilhamento` VARCHAR(40) NOT NULL,
  `criada_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_listas_token` (`token_compartilhamento`),
  KEY `idx_listas_usuario` (`usuario_id`),
  CONSTRAINT `fk_listas_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `lista_itens` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `lista_id` INT UNSIGNED NOT NULL,
  `tmdb_id` INT UNSIGNED NOT NULL,
  `tipo_midia` ENUM('movie', 'tv') NOT NULL,
  `formato` ENUM('filme', 'serie', 'animacao', 'documentario') NOT NULL DEFAULT 'filme',
  `adicionado_em` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_lista_item` (`lista_id`, `tmdb_id`, `tipo_midia`),
  CONSTRAINT `fk_lista_itens_lista` FOREIGN KEY (`lista_id`) REFERENCES `listas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;