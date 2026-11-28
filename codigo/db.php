<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function getDb(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_PORT, DB_NAME);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS usuarios (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(60) UNIQUE NOT NULL,
            nome VARCHAR(120) NOT NULL,
            email VARCHAR(190) UNIQUE NOT NULL,
            senha_hash VARCHAR(255) NOT NULL,
            data_nascimento DATE NOT NULL,
            cpf VARCHAR(11) UNIQUE,
            genero VARCHAR(40),
            status_texto VARCHAR(160) DEFAULT '',
            bio TEXT,
            avatar_url VARCHAR(500) DEFAULT '',
            banner_url VARCHAR(500) DEFAULT '',
            vitrine_json JSON,
            is_admin TINYINT(1) DEFAULT 0,
            status_conta ENUM('ativa', 'suspensa', 'banida', 'anonimizada') DEFAULT 'ativa',
            session_version INT UNSIGNED DEFAULT 1,
            ultima_atividade DATETIME DEFAULT CURRENT_TIMESTAMP,
            ultimo_ip VARCHAR(45) DEFAULT '',
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            tmdb_mirror_id VARCHAR(64) UNIQUE,
            tmdb_mirror_pass_enc TEXT,
            tmdb_session_id VARCHAR(128),
            tmdb_session_tipo VARCHAR(20) DEFAULT 'guest'
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS tokens_redefinicao (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED NOT NULL,
            token_hash CHAR(64) UNIQUE NOT NULL,
            expira_em DATETIME NOT NULL,
            usado TINYINT(1) DEFAULT 0,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS catalogo_usuario (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED NOT NULL,
            tmdb_id INT UNSIGNED NOT NULL,
            tipo_midia ENUM('movie', 'tv') NOT NULL,
            formato ENUM('filme', 'serie', 'animacao', 'documentario') NOT NULL DEFAULT 'filme',
            status ENUM('assistindo', 'assistido', 'pretendo', 'reassistido', 'abandonado') NOT NULL,
            favorito TINYINT(1) DEFAULT 0,
            nota DECIMAL(3,1),
            opiniao TEXT,
            contem_spoiler TINYINT(1) DEFAULT 0,
            duracao_minutos INT UNSIGNED DEFAULT 0,
            classificacao_indicativa TINYINT UNSIGNED DEFAULT 0,
            generos VARCHAR(255) DEFAULT '',
            atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_catalogo (usuario_id, tmdb_id, tipo_midia),
            INDEX idx_catalogo_usuario (usuario_id, status),
            INDEX idx_catalogo_obra (tmdb_id, tipo_midia),
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS episodios_assistidos (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED NOT NULL,
            tmdb_id INT UNSIGNED NOT NULL,
            temporada SMALLINT UNSIGNED NOT NULL,
            episodio SMALLINT UNSIGNED NOT NULL,
            duracao_minutos SMALLINT UNSIGNED DEFAULT 0,
            assistido_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_episodio (usuario_id, tmdb_id, temporada, episodio),
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS listas (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED NOT NULL,
            titulo VARCHAR(160) NOT NULL,
            descricao TEXT,
            copiada_de VARCHAR(60),
            token_compartilhamento VARCHAR(40) UNIQUE NOT NULL,
            criada_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS lista_itens (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            lista_id INT UNSIGNED NOT NULL,
            tmdb_id INT UNSIGNED NOT NULL,
            tipo_midia ENUM('movie', 'tv') NOT NULL,
            formato ENUM('filme', 'serie', 'animacao', 'documentario') NOT NULL DEFAULT 'filme',
            adicionado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_lista_item (lista_id, tmdb_id, tipo_midia),
            FOREIGN KEY (lista_id) REFERENCES listas(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS amizades (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            solicitante_id INT UNSIGNED NOT NULL,
            destinatario_id INT UNSIGNED NOT NULL,
            status ENUM('pendente', 'aceita') NOT NULL,
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_amizade (solicitante_id, destinatario_id),
            FOREIGN KEY (solicitante_id) REFERENCES usuarios(id) ON DELETE CASCADE,
            FOREIGN KEY (destinatario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS denuncias (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            denunciante_id INT UNSIGNED NOT NULL,
            tipo_alvo ENUM('perfil', 'avaliacao') NOT NULL,
            alvo_id INT UNSIGNED NOT NULL,
            motivo TEXT NOT NULL,
            status ENUM('aberta', 'resolvida') NOT NULL DEFAULT 'aberta',
            resolucao VARCHAR(120),
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_denuncia (denunciante_id, tipo_alvo, alvo_id),
            FOREIGN KEY (denunciante_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS conquistas_usuario (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED NOT NULL,
            codigo VARCHAR(60) NOT NULL,
            titulo VARCHAR(120) NOT NULL,
            tipo ENUM('medalha', 'namecard', 'banner') NOT NULL,
            desbloqueada_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_conquista (usuario_id, codigo),
            FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS auditoria (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            usuario_id INT UNSIGNED,
            acao VARCHAR(160) NOT NULL,
            detalhes TEXT,
            ip VARCHAR(45) DEFAULT '',
            criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_auditoria_data (criado_em)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

        CREATE TABLE IF NOT EXISTS configuracoes_sistema (
            chave VARCHAR(80) PRIMARY KEY,
            valor TEXT NOT NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    seedInitialData($pdo);
    return $pdo;
}

function seedInitialData(PDO $pdo): void
{
    $pdo->exec("INSERT IGNORE INTO configuracoes_sistema (chave, valor) VALUES ('cache_ttl', '900')");
    $pdo->exec("INSERT IGNORE INTO configuracoes_sistema (chave, valor) VALUES ('tmdb_recursos', '[\"/movie\",\"/tv\",\"/person\",\"/trending\"]')");

    $senhaPadrao = password_hash('Senha@123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("
        INSERT IGNORE INTO usuarios (username, nome, email, senha_hash, data_nascimento, status_texto, bio, avatar_url, vitrine_json, is_admin)
        VALUES (:username, :nome, :email, :senha_hash, :nasc, :status, :bio, :avatar, '{}', :admin)
    ");

    $stmt->execute([
        ':username' => 'fernando',
        ':nome' => 'Fernando',
        ':email' => 'fernando@email.com',
        ':senha_hash' => $senhaPadrao,
        ':nasc' => '1990-05-15',
        ':status' => 'Amante da sétima arte',
        ':bio' => 'Amante da sétima arte desde pequeno, com paixão por ficção científica e mistério.',
        ':avatar' => 'https://d2oir5eh8rty2e.cloudfront.net/assets/images/profile-pictures/image_820_v4sjem.webp?width=256&height=256&format=webp&quality=85',
        ':admin' => 0,
    ]);

    $stmt->execute([
        ':username' => 'adm',
        ':nome' => 'adm',
        ':email' => 'adm@plottwist.local',
        ':senha_hash' => $senhaPadrao,
        ':nasc' => '1985-01-01',
        ':status' => 'Administrador da plataforma',
        ':bio' => 'Conta administrativa.',
        ':avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=256&h=256&fit=crop',
        ':admin' => 1,
    ]);

    $fernando = $pdo->query("SELECT id FROM usuarios WHERE username = 'fernando'")->fetch();
    if ($fernando) {
        $stmtCat = $pdo->prepare("
            INSERT IGNORE INTO catalogo_usuario (usuario_id, tmdb_id, tipo_midia, formato, status, favorito, nota, duracao_minutos)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $obras = [
            [$fernando['id'], 157336, 'movie', 'filme', 'assistido', 1, 9.4, 169],
            [$fernando['id'], 335984, 'movie', 'filme', 'assistindo', 0, 9.1, 164],
            [$fernando['id'], 603, 'movie', 'filme', 'assistido', 1, 9.3, 136],
            [$fernando['id'], 70523, 'tv', 'serie', 'assistindo', 1, 9.5, 0],
            [$fernando['id'], 872585, 'movie', 'filme', 'pretendo', 0, 9.2, 180],
            [$fernando['id'], 693134, 'movie', 'filme', 'abandonado', 0, 9.3, 166],
        ];
        foreach ($obras as $obra) {
            $stmtCat->execute($obra);
        }
    }
}