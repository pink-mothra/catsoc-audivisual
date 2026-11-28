<?php
declare(strict_types=1);

define('TMDB_API_KEY', getenv('TMDB_API_KEY') ?: 'CHAVE API');
define('TMDB_BASE_URL', 'https://api.themoviedb.org/3');
define('CACHE_DIR', __DIR__ . '/cache');
define('CACHE_TTL', 900);
define('APP_ENC_KEY', getenv('APP_ENC_KEY') ?: '');

define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'plottwist');
define('DB_USER', getenv('DB_USER') ?: 'plottwist');
define('DB_PASS', getenv('DB_PASS') ?: 'senha_local');