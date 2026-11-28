<?php
declare(strict_types=1);
ini_set('display_errors', '0');

session_start();
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/tmdb_mirror.php';

header('Content-Type: application/json; charset=utf-8');

function jsonResponse(mixed $data, int $status = 200): never
{
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Length: ' . strlen($json));
    echo $json;
    exit;
}

function lerJson(): array
{
    return json_decode((string) file_get_contents('php://input'), true) ?? [];
}

function exigirLogin(PDO $pdo): array
{
    if (empty($_SESSION['user_id'])) {
        jsonResponse(['error' => 'Autenticação obrigatória'], 401);
    }

    $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || $user['status_conta'] !== 'ativa' || (int) $user['session_version'] !== (int) ($_SESSION['session_version'] ?? 0)) {
        session_destroy();
        jsonResponse(['error' => 'Sessão inválida ou encerrada'], 401);
    }

    $pdo->prepare('UPDATE usuarios SET ultima_atividade = CURRENT_TIMESTAMP, ultimo_ip = ? WHERE id = ?')
        ->execute([obterIp(), $user['id']]);

    return $user;
}

function exigirAdmin(PDO $pdo): array
{
    $user = exigirLogin($pdo);
    if (!(bool) $user['is_admin']) {
        jsonResponse(['error' => 'Acesso restrito a administradores'], 403);
    }
    return $user;
}

function exigirMaiorDeIdade(array $user): void
{
    if (calcularIdade($user['data_nascimento']) < 18) {
        jsonResponse(['error' => 'Funcionalidade social bloqueada para menores de 18 anos.'], 403);
    }
}

function obterCacheTtl(PDO $pdo): int
{
    $val = $pdo->query("SELECT valor FROM configuracoes_sistema WHERE chave = 'cache_ttl'")->fetchColumn();
    return max(60, (int) ($val ?: CACHE_TTL));
}

function fetchTmdb(PDO $pdo, string $endpoint, array $params = []): array
{
    if (!is_dir(CACHE_DIR)) {
        mkdir(CACHE_DIR, 0755, true);
    }

    $query = array_merge([
        'api_key' => TMDB_API_KEY,
        'language' => 'pt-BR',
        'include_adult' => 'false',
    ], $params);

    $url = TMDB_BASE_URL . $endpoint . '?' . http_build_query($query);
    $cacheFile = CACHE_DIR . '/' . sha1($url) . '.json';
    $ttl = obterCacheTtl($pdo);

    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $ttl) {
        return json_decode((string) file_get_contents($cacheFile), true);
    }

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_HTTPHEADER => ['Accept: application/json'],
    ]);
    $body = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    if ($body === false || $code >= 400) {
        if (file_exists($cacheFile)) {
            return json_decode((string) file_get_contents($cacheFile), true);
        }
        throw new RuntimeException("Falha ao consultar TMDb (HTTP {$code})");
    }

    file_put_contents($cacheFile, $body);
    return json_decode($body, true);
}

function extrairClassificacaoBr(array $detalhes, string $tipo): int
{
    if ($tipo === 'movie') {
        foreach ($detalhes['release_dates']['results'] ?? [] as $pais) {
            if ($pais['iso_3166_1'] === 'BR') {
                foreach ($pais['release_dates'] as $rd) {
                    $cert = strtoupper(trim((string) ($rd['certification'] ?? '')));
                    if ($cert === 'L') {
                        return 0;
                    }
                    if (is_numeric($cert)) {
                        return (int) $cert;
                    }
                }
            }
        }
    } else {
        foreach ($detalhes['content_ratings']['results'] ?? [] as $pais) {
            if ($pais['iso_3166_1'] === 'BR') {
                $cert = strtoupper(trim((string) ($pais['rating'] ?? '')));
                if ($cert === 'L') {
                    return 0;
                }
                if (is_numeric($cert)) {
                    return (int) $cert;
                }
            }
        }
    }
    return 0;
}

function montarDadosUsuario(PDO $pdo, array $user): array
{
    unset($user['senha_hash'], $user['tmdb_mirror_id'], $user['tmdb_mirror_pass_enc'], $user['tmdb_session_id']);

    $stats = $pdo->prepare("
        SELECT
            SUM(CASE WHEN formato = 'filme' AND status IN ('assistido', 'reassistido') THEN 1 ELSE 0 END) AS total_filmes,
            SUM(CASE WHEN formato IN ('serie', 'animacao', 'documentario') THEN 1 ELSE 0 END) AS total_series,
            SUM(CASE WHEN tipo_midia = 'movie' AND status IN ('assistido', 'reassistido') THEN duracao_minutos ELSE 0 END) AS minutos_filmes
        FROM catalogo_usuario WHERE usuario_id = ?
    ");
    $stats->execute([$user['id']]);
    $s = $stats->fetch();

    $ep = $pdo->prepare('SELECT COUNT(*) AS total_ep, COALESCE(SUM(duracao_minutos), 0) AS min_ep FROM episodios_assistidos WHERE usuario_id = ?');
    $ep->execute([$user['id']]);
    $e = $ep->fetch();

    $stGen = $pdo->prepare("SELECT generos FROM catalogo_usuario WHERE usuario_id = ? AND generos != ''");
    $stGen->execute([$user['id']]);
    $contagemGen = [];
    foreach ($stGen->fetchAll() as $row) {
        foreach (explode(',', (string) $row['generos']) as $g) {
            $g = trim($g);
            if ($g !== '') {
                $contagemGen[$g] = ($contagemGen[$g] ?? 0) + 1;
            }
        }
    }
    arsort($contagemGen);
    $generoPredominante = $contagemGen ? (string) array_key_first($contagemGen) : 'Nenhum';

    $conq = $pdo->prepare('SELECT codigo, titulo, tipo, desbloqueada_em FROM conquistas_usuario WHERE usuario_id = ?');
    $conq->execute([$user['id']]);

    $totalMin = (int) ($s['minutos_filmes'] ?? 0) + (int) ($e['min_ep'] ?? 0);
    $user['isAdmin'] = (bool) $user['is_admin'];
    $user['idade'] = calcularIdade($user['data_nascimento']);
    $user['menor_idade'] = $user['idade'] < 18;
    $user['vitrine'] = json_decode((string) ($user['vitrine_json'] ?: '{}'), true);
    $user['conquistas'] = $conq->fetchAll();
    $user['estatisticas'] = [
        'total_filmes' => (int) ($s['total_filmes'] ?? 0),
        'total_series' => (int) ($s['total_series'] ?? 0),
        'total_episodios' => (int) ($e['total_ep'] ?? 0),
        'genero_predominante' => $generoPredominante,
        'tempo_total' => formatarTempoTela($totalMin),
    ];

    return $user;
}

$acao = $_GET['acao'] ?? '';
$pdo = getDb();

try {
    switch ($acao) {
        case 'validar_nome':
            jsonResponse(['valido' => !contemNomeImproprio(trim((string) ($_GET['valor'] ?? '')))]);

        case 'cadastrar':
            $in = lerJson();
            $nome = trim((string) ($in['nome'] ?? ''));
            $username = strtolower(ltrim(trim((string) ($in['username'] ?? '')), '@'));
            $email = strtolower(trim((string) ($in['email'] ?? '')));
            $senha = (string) ($in['password'] ?? '');
            $nasc = trim((string) ($in['data_nascimento'] ?? ''));
            $cpf = preg_replace('/\D+/', '', (string) ($in['cpf'] ?? ''));
            $genero = trim((string) ($in['genero'] ?? ''));

            if ($nome === '' || $username === '' || $email === '' || $nasc === '') {
                jsonResponse(['error' => 'Preencha todos os campos obrigatórios.'], 400);
            }
            if (contemNomeImproprio($nome) || contemNomeImproprio($username)) {
                jsonResponse(['error' => 'Nome de usuário ou exibição contém termo impróprio.'], 400);
            }
            if (!validarComplexidadeSenha($senha)) {
                jsonResponse(['error' => 'A senha deve ter 8+ caracteres, maiúscula, minúscula, número e símbolo.'], 400);
            }
            if ($cpf !== '' && !validarCpf($cpf)) {
                jsonResponse(['error' => 'CPF inválido.'], 400);
            }

            $espelho = gerarCredenciaisEspelho();
            $tmdbSession = criarSessaoConvidadoTmdb();

            try {
                $pdo->prepare("
                    INSERT INTO usuarios (username, nome, email, senha_hash, data_nascimento, cpf, genero, vitrine_json, is_admin, tmdb_mirror_id, tmdb_mirror_pass_enc, tmdb_session_id, ultimo_ip)
                    VALUES (?, ?, ?, ?, ?, ?, ?, '{}', 0, ?, ?, ?, ?)
                ")->execute([
                    $username,
                    $nome,
                    $email,
                    password_hash($senha, PASSWORD_DEFAULT),
                    $nasc,
                    $cpf ?: null,
                    $genero ?: null,
                    $espelho['mirror_id'],
                    $espelho['mirror_pass_enc'],
                    $tmdbSession,
                    obterIp(),
                ]);
            } catch (PDOException) {
                jsonResponse(['error' => 'Usuário, e-mail ou CPF já cadastrado.'], 409);
            }

            $novoId = (int) $pdo->lastInsertId();
            registrarAuditoria($pdo, $novoId, 'Cadastro de conta', "@{$username}");
            jsonResponse(['ok' => true, 'username' => $username], 201);

        case 'login':
            $in = lerJson();
            $username = strtolower(ltrim(trim((string) ($in['username'] ?? '')), '@'));
            $senha = (string) ($in['password'] ?? '');

            $stmt = $pdo->prepare('SELECT * FROM usuarios WHERE username = ?');
            $stmt->execute([$username]);
            $user = $stmt->fetch();

            if (!$user || !password_verify($senha, $user['senha_hash'])) {
                jsonResponse(['error' => 'Usuário ou senha inválidos.'], 401);
            }
            if ($user['status_conta'] !== 'ativa') {
                jsonResponse(['error' => "Conta {$user['status_conta']}."], 403);
            }

            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['session_version'] = (int) $user['session_version'];
            registrarAuditoria($pdo, (int) $user['id'], 'Acesso', "@{$username}");
            jsonResponse(montarDadosUsuario($pdo, $user));

        case 'sessao':
            jsonResponse(montarDadosUsuario($pdo, exigirLogin($pdo)));

        case 'logout':
            $_SESSION = [];
            session_destroy();
            jsonResponse(['ok' => true]);

        case 'solicitar_redefinicao':
            $email = strtolower(trim((string) (lerJson()['email'] ?? '')));
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ? AND status_conta = 'ativa'");
            $stmt->execute([$email]);
            $u = $stmt->fetch();
            if ($u) {
                $token = bin2hex(random_bytes(24));
                $expira = (new DateTimeImmutable('+30 minutes'))->format('Y-m-d H:i:s');
                $pdo->prepare('INSERT INTO tokens_redefinicao (usuario_id, token_hash, expira_em) VALUES (?, ?, ?)')
                    ->execute([$u['id'], hash('sha256', $token), $expira]);
                registrarAuditoria($pdo, (int) $u['id'], 'Solicitação de redefinição de senha');
                jsonResponse(['ok' => true, 'token_dev' => $token]);
            }
            jsonResponse(['ok' => true]);

        case 'redefinir_senha':
            $in = lerJson();
            $token = (string) ($in['token'] ?? '');
            $novaSenha = (string) ($in['nova_senha'] ?? '');
            if (!validarComplexidadeSenha($novaSenha)) {
                jsonResponse(['error' => 'Senha fora dos requisitos de complexidade.'], 400);
            }
            $stmt = $pdo->prepare('SELECT * FROM tokens_redefinicao WHERE token_hash = ? AND usado = 0 AND expira_em > NOW()');
            $stmt->execute([hash('sha256', $token)]);
            $row = $stmt->fetch();
            if (!$row) {
                jsonResponse(['error' => 'Token inválido ou expirado.'], 400);
            }
            $pdo->prepare('UPDATE usuarios SET senha_hash = ?, session_version = session_version + 1 WHERE id = ?')
                ->execute([password_hash($novaSenha, PASSWORD_DEFAULT), $row['usuario_id']]);
            $pdo->prepare('UPDATE tokens_redefinicao SET usado = 1 WHERE id = ?')->execute([$row['id']]);
            registrarAuditoria($pdo, (int) $row['usuario_id'], 'Senha redefinida');
            jsonResponse(['ok' => true]);

        case 'upload_avatar':
            $user = exigirLogin($pdo);
            if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
                jsonResponse(['error' => 'Nenhum arquivo válido enviado.'], 400);
            }

            $arquivo = $_FILES['avatar'];
            if ($arquivo['size'] > 2 * 1024 * 1024) {
                jsonResponse(['error' => 'Imagem excede o limite de 2 MB.'], 400);
            }

            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
            $mapa = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
                'image/gif' => 'gif',
            ];
            if (!isset($mapa[$mime])) {
                jsonResponse(['error' => 'Formato inválido. Use JPG, PNG, WebP ou GIF.'], 400);
            }

            $dir = __DIR__ . '/uploads';
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            $nomeArquivo = sprintf('avatar_%d_%d.%s', $user['id'], time(), $mapa[$mime]);
            if (!move_uploaded_file($arquivo['tmp_name'], $dir . '/' . $nomeArquivo)) {
                jsonResponse(['error' => 'Falha ao salvar imagem no servidor.'], 500);
            }

            $caminhoRelativo = 'uploads/' . $nomeArquivo;
            $pdo->prepare('UPDATE usuarios SET avatar_url = ? WHERE id = ?')->execute([$caminhoRelativo, $user['id']]);
            registrarAuditoria($pdo, (int) $user['id'], 'Alteração de foto de perfil');
            jsonResponse(['ok' => true, 'avatar_url' => $caminhoRelativo]);

        case 'editar_perfil':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $nome = trim((string) ($in['nome'] ?? $user['nome']));
            if (contemNomeImproprio($nome)) {
                jsonResponse(['error' => 'Nome impróprio.'], 400);
            }
            $bio = trim((string) ($in['bio'] ?? $user['bio']));
            $avatar = trim((string) ($in['avatar_url'] ?? $user['avatar_url']));
            $vitrine = json_encode($in['vitrine'] ?? json_decode((string) ($user['vitrine_json'] ?: '{}'), true), JSON_UNESCAPED_UNICODE);

            $pdo->prepare('UPDATE usuarios SET nome = ?, bio = ?, avatar_url = ?, vitrine_json = ? WHERE id = ?')
                ->execute([$nome, $bio, $avatar, $vitrine, $user['id']]);
            registrarAuditoria($pdo, (int) $user['id'], 'Edição de perfil');
            jsonResponse(['ok' => true]);

        case 'excluir_conta':
            $user = exigirLogin($pdo);
            if (!password_verify((string) (lerJson()['password'] ?? ''), $user['senha_hash'])) {
                jsonResponse(['error' => 'Senha incorreta.'], 401);
            }
            anonimizarContaLgpd($pdo, (int) $user['id']);
            $_SESSION = [];
            session_destroy();
            jsonResponse(['ok' => true]);

        case 'perfil_publico':
            $user = exigirLogin($pdo);
            exigirMaiorDeIdade($user);
            $alvoId = (int) ($_GET['id'] ?? 0);

            $st = $pdo->prepare("SELECT id, username, nome, status_texto, bio, avatar_url, banner_url, vitrine_json FROM usuarios WHERE id = ? AND status_conta = 'ativa'");
            $st->execute([$alvoId]);
            $alvo = $st->fetch();
            if (!$alvo) {
                jsonResponse(['error' => 'Perfil não encontrado.'], 404);
            }

            $stAmz = $pdo->prepare("
                SELECT status FROM amizades
                WHERE ((solicitante_id = ? AND destinatario_id = ?) OR (solicitante_id = ? AND destinatario_id = ?))
                  AND status = 'aceita'
                LIMIT 1
            ");
            $stAmz->execute([$user['id'], $alvoId, $alvoId, $user['id']]);
            $saoAmigos = (bool) $stAmz->fetch();

            $stats = $pdo->prepare("
                SELECT
                    SUM(CASE WHEN formato = 'filme' AND status IN ('assistido', 'reassistido') THEN 1 ELSE 0 END) AS total_filmes,
                    SUM(CASE WHEN formato IN ('serie', 'animacao', 'documentario') THEN 1 ELSE 0 END) AS total_series,
                    SUM(CASE WHEN tipo_midia = 'movie' AND status IN ('assistido', 'reassistido') THEN duracao_minutos ELSE 0 END) AS minutos_filmes
                FROM catalogo_usuario WHERE usuario_id = ?
            ");
            $stats->execute([$alvoId]);
            $s = $stats->fetch();

            $ep = $pdo->prepare('SELECT COUNT(*) AS total_ep, COALESCE(SUM(duracao_minutos), 0) AS min_ep FROM episodios_assistidos WHERE usuario_id = ?');
            $ep->execute([$alvoId]);
            $e = $ep->fetch();

            $stGen = $pdo->prepare("SELECT generos FROM catalogo_usuario WHERE usuario_id = ? AND generos != ''");
            $stGen->execute([$alvoId]);
            $contagemGen = [];
            foreach ($stGen->fetchAll() as $row) {
                foreach (explode(',', (string) $row['generos']) as $g) {
                    $g = trim($g);
                    if ($g !== '') {
                        $contagemGen[$g] = ($contagemGen[$g] ?? 0) + 1;
                    }
                }
            }
            arsort($contagemGen);
            $generoPredominante = $contagemGen ? (string) array_key_first($contagemGen) : 'Nenhum';

            $conq = $pdo->prepare('SELECT codigo, titulo, tipo, desbloqueada_em FROM conquistas_usuario WHERE usuario_id = ? ORDER BY desbloqueada_em DESC');
            $conq->execute([$alvoId]);

            $totalMin = (int) ($s['minutos_filmes'] ?? 0) + (int) ($e['min_ep'] ?? 0);

            jsonResponse([
                'id' => (int) $alvo['id'],
                'username' => $alvo['username'],
                'nome' => $alvo['nome'],
                'status_texto' => $alvo['status_texto'],
                'bio' => $alvo['bio'],
                'avatar_url' => $alvo['avatar_url'],
                'banner_url' => $alvo['banner_url'],
                'sao_amigos' => $saoAmigos,
                'sintonia' => $saoAmigos ? calcularSintonia($pdo, (int) $user['id'], $alvoId) : null,
                'estatisticas' => [
                    'tempo_total' => formatarTempoTela($totalMin),
                    'total_filmes' => (int) ($s['total_filmes'] ?? 0),
                    'total_series' => (int) ($s['total_series'] ?? 0),
                    'total_episodios' => (int) ($e['total_ep'] ?? 0),
                    'genero_predominante' => $generoPredominante,
                ],
                'conquistas' => $conq->fetchAll(),
            ]);

        case 'catalogo':
            $user = exigirLogin($pdo);
            $pagina = max(1, (int) ($_GET['pagina'] ?? 1));
            $limite = 20;
            $offset = ($pagina - 1) * $limite;

            $stmt = $pdo->prepare('SELECT * FROM catalogo_usuario WHERE usuario_id = ? ORDER BY atualizado_em DESC LIMIT ? OFFSET ?');
            $stmt->bindValue(1, $user['id'], PDO::PARAM_INT);
            $stmt->bindValue(2, $limite, PDO::PARAM_INT);
            $stmt->bindValue(3, $offset, PDO::PARAM_INT);
            $stmt->execute();
            $itens = $stmt->fetchAll();

            $resultado = [];
            foreach ($itens as $item) {
                $det = fetchTmdb($pdo, "/{$item['tipo_midia']}/{$item['tmdb_id']}");
                $img = $det['backdrop_path'] ?? $det['poster_path'] ?? '';
                $resultado[] = array_merge($item, [
                    'titulo' => $det['title'] ?? $det['name'] ?? '',
                    'ano' => substr($det['release_date'] ?? $det['first_air_date'] ?? '', 0, 4),
                    'poster' => $img ? "https://image.tmdb.org/t/p/w500{$img}" : '',
                    'nota_tmdb' => round((float) ($det['vote_average'] ?? 0), 1),
                ]);
            }
            jsonResponse(['pagina' => $pagina, 'itens' => $resultado]);

        case 'salvar_obra':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $tmdbId = (int) ($in['tmdb_id'] ?? 0);
            $tipo = $in['tipo_midia'] ?? 'movie';
            $formato = $in['formato'] ?? ($tipo === 'tv' ? 'serie' : 'filme');
            $status = $in['status'] ?? 'pretendo';
            $fav = !empty($in['favorito']) ? 1 : 0;
            $nota = isset($in['nota']) && $in['nota'] !== '' ? max(1, min(10, (float) $in['nota'])) : null;
            $opiniao = isset($in['opiniao']) ? trim((string) $in['opiniao']) : null;
            $spoiler = !empty($in['contem_spoiler']) ? 1 : 0;

            $det = fetchTmdb($pdo, "/{$tipo}/{$tmdbId}", ['append_to_response' => $tipo === 'movie' ? 'release_dates' : 'content_ratings']);
            $classificacao = extrairClassificacaoBr($det, $tipo);
            if ($classificacao > calcularIdade($user['data_nascimento'])) {
                jsonResponse(['error' => 'Acesso restrito pela classificação indicativa.'], 403);
            }

            $duracao = (int) ($det['runtime'] ?? 0);
            $generos = implode(', ', array_map(fn($g) => $g['name'], $det['genres'] ?? []));

            $pdo->prepare("
                INSERT INTO catalogo_usuario (usuario_id, tmdb_id, tipo_midia, formato, status, favorito, nota, opiniao, contem_spoiler, duracao_minutos, classificacao_indicativa, generos)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    status = VALUES(status), favorito = VALUES(favorito), nota = VALUES(nota),
                    opiniao = VALUES(opiniao), contem_spoiler = VALUES(contem_spoiler),
                    duracao_minutos = VALUES(duracao_minutos), atualizado_em = CURRENT_TIMESTAMP
            ")->execute([$user['id'], $tmdbId, $tipo, $formato, $status, $fav, $nota, $opiniao, $spoiler, $duracao, $classificacao, $generos]);

            verificarConquistas($pdo, (int) $user['id']);
            registrarAuditoria($pdo, (int) $user['id'], 'Atualização de obra no catálogo', "{$tipo}:{$tmdbId} -> {$status}");
            jsonResponse(['ok' => true]);

        case 'remover_obra':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $pdo->prepare('DELETE FROM catalogo_usuario WHERE usuario_id = ? AND tmdb_id = ? AND tipo_midia = ?')
                ->execute([$user['id'], (int) $in['tmdb_id'], $in['tipo_midia']]);
            $pdo->prepare('DELETE FROM episodios_assistidos WHERE usuario_id = ? AND tmdb_id = ?')
                ->execute([$user['id'], (int) $in['tmdb_id']]);
            registrarAuditoria($pdo, (int) $user['id'], 'Remoção de obra do catálogo', "{$in['tipo_midia']}:{$in['tmdb_id']}");
            jsonResponse(['ok' => true]);

        case 'marcar_episodio':
            $user = exigirLogin($pdo);
            $in = lerJson();
            if (!empty($in['assistido'])) {
                $pdo->prepare('INSERT IGNORE INTO episodios_assistidos (usuario_id, tmdb_id, temporada, episodio, duracao_minutos) VALUES (?, ?, ?, ?, ?)')
                    ->execute([$user['id'], (int) $in['tmdb_id'], (int) $in['temporada'], (int) $in['episodio'], (int) ($in['duracao_minutos'] ?? 45)]);
            } else {
                $pdo->prepare('DELETE FROM episodios_assistidos WHERE usuario_id = ? AND tmdb_id = ? AND temporada = ? AND episodio = ?')
                    ->execute([$user['id'], (int) $in['tmdb_id'], (int) $in['temporada'], (int) $in['episodio']]);
            }
            verificarConquistas($pdo, (int) $user['id']);
            jsonResponse(['ok' => true]);

        case 'listas':
            $user = exigirLogin($pdo);
            $stmt = $pdo->prepare('SELECT * FROM listas WHERE usuario_id = ? ORDER BY criada_em DESC');
            $stmt->execute([$user['id']]);
            $listas = $stmt->fetchAll();
            foreach ($listas as &$l) {
                $it = $pdo->prepare('SELECT * FROM lista_itens WHERE lista_id = ?');
                $it->execute([$l['id']]);
                $itens = [];
                foreach ($it->fetchAll() as $row) {
                    try {
                        $det = fetchTmdb($pdo, "/{$row['tipo_midia']}/{$row['tmdb_id']}");
                        $img = $det['poster_path'] ?? $det['backdrop_path'] ?? '';
                        $row['titulo'] = $det['title'] ?? $det['name'] ?? "#{$row['tmdb_id']}";
                        $row['poster'] = $img ? "https://image.tmdb.org/t/p/w200{$img}" : '';
                    } catch (Throwable) {
                        $row['titulo'] = "#{$row['tmdb_id']}";
                        $row['poster'] = '';
                    }
                    $itens[] = $row;
                }
                $l['itens'] = $itens;
            }
            jsonResponse($listas);

        case 'criar_lista':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $token = bin2hex(random_bytes(10));
            $pdo->prepare('INSERT INTO listas (usuario_id, titulo, descricao, token_compartilhamento) VALUES (?, ?, ?, ?)')
                ->execute([$user['id'], trim((string) $in['titulo']), trim((string) ($in['descricao'] ?? '')), $token]);
            registrarAuditoria($pdo, (int) $user['id'], 'Criação de lista', (string) $in['titulo']);
            jsonResponse(['ok' => true, 'token' => $token], 201);

        case 'adicionar_item_lista':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $listaId = (int) ($in['lista_id'] ?? 0);
            $tmdbId = (int) ($in['tmdb_id'] ?? 0);
            $tipo = $in['tipo_midia'] ?? 'movie';
            $formato = $in['formato'] ?? ($tipo === 'tv' ? 'serie' : 'filme');

            $st = $pdo->prepare('SELECT id FROM listas WHERE id = ? AND usuario_id = ?');
            $st->execute([$listaId, $user['id']]);
            if (!$st->fetch()) {
                jsonResponse(['error' => 'Lista não encontrada.'], 404);
            }

            $pdo->prepare('INSERT IGNORE INTO lista_itens (lista_id, tmdb_id, tipo_midia, formato) VALUES (?, ?, ?, ?)')
                ->execute([$listaId, $tmdbId, $tipo, $formato]);
            jsonResponse(['ok' => true]);

        case 'remover_item_lista':
            $user = exigirLogin($pdo);
            $in = lerJson();
            $listaId = (int) ($in['lista_id'] ?? 0);
            $tmdbId = (int) ($in['tmdb_id'] ?? 0);
            $tipo = $in['tipo_midia'] ?? 'movie';

            $st = $pdo->prepare('SELECT id FROM listas WHERE id = ? AND usuario_id = ?');
            $st->execute([$listaId, $user['id']]);
            if (!$st->fetch()) {
                jsonResponse(['error' => 'Lista não encontrada.'], 404);
            }

            $pdo->prepare('DELETE FROM lista_itens WHERE lista_id = ? AND tmdb_id = ? AND tipo_midia = ?')
                ->execute([$listaId, $tmdbId, $tipo]);
            jsonResponse(['ok' => true]);

        case 'excluir_lista':
            $user = exigirLogin($pdo);
            $listaId = (int) (lerJson()['lista_id'] ?? 0);
            $pdo->prepare('DELETE FROM lista_itens WHERE lista_id = ? AND lista_id IN (SELECT id FROM listas WHERE usuario_id = ?)')
                ->execute([$listaId, $user['id']]);
            $pdo->prepare('DELETE FROM listas WHERE id = ? AND usuario_id = ?')
                ->execute([$listaId, $user['id']]);
            jsonResponse(['ok' => true]);

        case 'seguir_lista':
            $user = exigirLogin($pdo);
            exigirMaiorDeIdade($user);
            $orig = $pdo->prepare('SELECT l.*, u.username FROM listas l JOIN usuarios u ON u.id = l.usuario_id WHERE l.token_compartilhamento = ?');
            $orig->execute([trim((string) (lerJson()['token'] ?? ''))]);
            $listaOrig = $orig->fetch();
            if (!$listaOrig) {
                jsonResponse(['error' => 'Lista não encontrada.'], 404);
            }
            $novoToken = bin2hex(random_bytes(10));
            $pdo->prepare('INSERT INTO listas (usuario_id, titulo, descricao, copiada_de, token_compartilhamento) VALUES (?, ?, ?, ?, ?)')
                ->execute([$user['id'], $listaOrig['titulo'], $listaOrig['descricao'], $listaOrig['username'], $novoToken]);
            $novaListaId = (int) $pdo->lastInsertId();
            $pdo->prepare('INSERT INTO lista_itens (lista_id, tmdb_id, tipo_midia, formato) SELECT ?, tmdb_id, tipo_midia, formato FROM lista_itens WHERE lista_id = ?')
                ->execute([$novaListaId, $listaOrig['id']]);
            jsonResponse(['ok' => true, 'lista_id' => $novaListaId], 201);
case 'ver_lista_compartilhada':
            exigirLogin($pdo);
            $token = trim((string) ($_GET['token'] ?? ''));
            $st = $pdo->prepare('SELECT l.*, u.username AS autor FROM listas l JOIN usuarios u ON u.id = l.usuario_id WHERE l.token_compartilhamento = ?');
            $st->execute([$token]);
            $lista = $st->fetch();
            if (!$lista) {
                jsonResponse(['error' => 'Lista não encontrada.'], 404);
            }

            $it = $pdo->prepare('SELECT * FROM lista_itens WHERE lista_id = ?');
            $it->execute([$lista['id']]);
            $itens = [];
            foreach ($it->fetchAll() as $row) {
                try {
                    $det = fetchTmdb($pdo, "/{$row['tipo_midia']}/{$row['tmdb_id']}");
                    $img = $det['poster_path'] ?? $det['backdrop_path'] ?? '';
                    $row['titulo'] = $det['title'] ?? $det['name'] ?? "#{$row['tmdb_id']}";
                    $row['poster'] = $img ? "https://image.tmdb.org/t/p/w200{$img}" : '';
                } catch (Throwable) {
                    $row['titulo'] = "#{$row['tmdb_id']}";
                    $row['poster'] = '';
                }
                $itens[] = $row;
            }
            $lista['itens'] = $itens;
            jsonResponse($lista);
        case 'amizades':
            $user = exigirLogin($pdo);
            exigirMaiorDeIdade($user);
            $stmt = $pdo->prepare("
                SELECT a.id, a.status, a.solicitante_id, u.id AS amigo_id, u.username, u.nome, u.avatar_url
                FROM amizades a
                JOIN usuarios u ON u.id = CASE WHEN a.solicitante_id = ? THEN a.destinatario_id ELSE a.solicitante_id END
                WHERE a.solicitante_id = ? OR a.destinatario_id = ?
            ");
            $stmt->execute([$user['id'], $user['id'], $user['id']]);
            $rows = $stmt->fetchAll();
            foreach ($rows as &$r) {
                $r['sintonia'] = $r['status'] === 'aceita' ? calcularSintonia($pdo, (int) $user['id'], (int) $r['amigo_id']) : null;
            }
            jsonResponse($rows);

        case 'solicitar_amizade':
            $user = exigirLogin($pdo);
            exigirMaiorDeIdade($user);
            $meuId = (int) $user['id'];
            $alvoId = (int) (lerJson()['destinatario_id'] ?? 0);

            if ($alvoId <= 0 || $alvoId === $meuId) {
                jsonResponse(['error' => 'Usuário inválido.'], 400);
            }

            $stmt = $pdo->prepare("
                SELECT id, solicitante_id, status
                FROM amizades
                WHERE (solicitante_id = ? AND destinatario_id = ?)
                   OR (solicitante_id = ? AND destinatario_id = ?)
                LIMIT 1
            ");
            $stmt->execute([$meuId, $alvoId, $alvoId, $meuId]);
            $existente = $stmt->fetch();

            if ($existente) {
                if ($existente['status'] === 'aceita') {
                    jsonResponse(['error' => 'Vocês já são amigos.'], 409);
                }
                if ((int) $existente['solicitante_id'] === $meuId) {
                    jsonResponse(['error' => 'Solicitação já enviada.'], 409);
                }
                $pdo->prepare("UPDATE amizades SET status = 'aceita' WHERE id = ?")->execute([$existente['id']]);
                jsonResponse(['ok' => true, 'status' => 'aceita']);
            }

            $pdo->prepare("INSERT INTO amizades (solicitante_id, destinatario_id, status) VALUES (?, ?, 'pendente')")
                ->execute([$meuId, $alvoId]);
            jsonResponse(['ok' => true, 'status' => 'enviada']);

        case 'responder_amizade':
            $user = exigirLogin($pdo);
            exigirMaiorDeIdade($user);
            $in = lerJson();
            if (!empty($in['aceitar'])) {
                $pdo->prepare("UPDATE amizades SET status = 'aceita' WHERE id = ? AND destinatario_id = ?")
                    ->execute([(int) $in['amizade_id'], $user['id']]);
            } else {
                $pdo->prepare('DELETE FROM amizades WHERE id = ? AND (destinatario_id = ? OR solicitante_id = ?)')
                    ->execute([(int) $in['amizade_id'], $user['id'], $user['id']]);
            }
            jsonResponse(['ok' => true]);

        case 'denunciar':
            $user = exigirLogin($pdo);
            $in = lerJson();
            try {
                $pdo->prepare('INSERT INTO denuncias (denunciante_id, tipo_alvo, alvo_id, motivo) VALUES (?, ?, ?, ?)')
                    ->execute([$user['id'], $in['tipo_alvo'], (int) $in['alvo_id'], trim((string) $in['motivo'])]);
            } catch (PDOException) {
                jsonResponse(['error' => 'Você já registrou uma denúncia para este item.'], 409);
            }
            registrarAuditoria($pdo, (int) $user['id'], 'Denúncia enviada', "{$in['tipo_alvo']} #{$in['alvo_id']}");
            jsonResponse(['ok' => true], 201);

        case 'tendencias':
            exigirLogin($pdo);
            $data = fetchTmdb($pdo, '/trending/all/week');
            $filtrados = array_values(array_filter($data['results'] ?? [], fn($i) => in_array($i['media_type'] ?? '', ['movie', 'tv'], true)));
            jsonResponse(array_slice($filtrados, 0, 12));

        case 'recomendacoes':
            $user = exigirLogin($pdo);
            $st = $pdo->prepare('SELECT tmdb_id, tipo_midia FROM catalogo_usuario WHERE usuario_id = ? ORDER BY nota DESC, atualizado_em DESC LIMIT 1');
            $st->execute([$user['id']]);
            $base = $st->fetch();

            if ($base) {
                $data = fetchTmdb($pdo, "/{$base['tipo_midia']}/{$base['tmdb_id']}/recommendations");
                $itens = array_map(function ($i) use ($base) {
                    $i['media_type'] = $i['media_type'] ?? $base['tipo_midia'];
                    return $i;
                }, $data['results'] ?? []);
            } else {
                $data = fetchTmdb($pdo, '/movie/top_rated');
                $itens = array_map(function ($i) {
                    $i['media_type'] = 'movie';
                    return $i;
                }, $data['results'] ?? []);
            }

            jsonResponse(array_slice($itens, 0, 12));

        case 'buscar':
            $user = exigirLogin($pdo);
            $q = trim((string) ($_GET['q'] ?? ''));
            $pagina = max(1, (int) ($_GET['pagina'] ?? 1));
            $tmdb = $q !== '' ? fetchTmdb($pdo, '/search/multi', ['query' => $q, 'page' => $pagina]) : ['results' => [], 'total_pages' => 1];

            $usuarios = [];
            if ($q !== '' && calcularIdade($user['data_nascimento']) >= 18) {
                $st = $pdo->prepare("
                    SELECT u.id, u.username, u.nome, u.avatar_url,
                        (SELECT
                            CASE
                                WHEN a.status = 'aceita' THEN 'aceita'
                                WHEN a.solicitante_id = ? THEN 'enviada'
                                ELSE 'recebida'
                            END
                         FROM amizades a
                         WHERE (a.solicitante_id = ? AND a.destinatario_id = u.id)
                            OR (a.solicitante_id = u.id AND a.destinatario_id = ?)
                         LIMIT 1
                        ) AS status_amizade
                    FROM usuarios u
                    WHERE u.status_conta = 'ativa'
                      AND u.id != ?
                      AND (u.username LIKE ? OR u.nome LIKE ?)
                    LIMIT 10
                ");
                $st->execute([$user['id'], $user['id'], $user['id'], $user['id'], "%{$q}%", "%{$q}%"]);
                $usuarios = $st->fetchAll();
            }
            jsonResponse(['tmdb' => $tmdb, 'usuarios' => $usuarios]);

        case 'detalhes':
            $user = exigirLogin($pdo);
            $tipo = $_GET['tipo'] ?? '';
            $id = (int) ($_GET['id'] ?? 0);
            if (!in_array($tipo, ['movie', 'tv', 'person'], true) || $id <= 0) {
                jsonResponse(['error' => 'Parâmetros inválidos'], 400);
            }
            $extra = $tipo === 'movie' ? 'release_dates,credits' : ($tipo === 'tv' ? 'content_ratings,credits' : 'combined_credits');
            $det = fetchTmdb($pdo, "/{$tipo}/{$id}", ['append_to_response' => $extra]);
            if ($tipo !== 'person' && extrairClassificacaoBr($det, $tipo) > calcularIdade($user['data_nascimento'])) {
                jsonResponse(['error' => 'Conteúdo restrito para sua faixa etária.'], 403);
            }
            jsonResponse($det);

        case 'estatisticas_comunidade':
            exigirLogin($pdo);
            $ativos = (int) $pdo->query("SELECT COUNT(*) FROM usuarios WHERE status_conta = 'ativa' AND ultima_atividade >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
            $obras = (int) $pdo->query('SELECT COUNT(*) FROM catalogo_usuario')->fetchColumn();
            $avaliacoes = (int) $pdo->query('SELECT COUNT(*) FROM catalogo_usuario WHERE nota IS NOT NULL')->fetchColumn();
            $mediaGeral = round((float) $pdo->query('SELECT COALESCE(AVG(nota), 0) FROM catalogo_usuario WHERE nota IS NOT NULL')->fetchColumn(), 2);

            $comOpiniao = (int) $pdo->query("SELECT COUNT(*) FROM catalogo_usuario WHERE opiniao IS NOT NULL AND opiniao != ''")->fetchColumn();
            $comSpoiler = (int) $pdo->query('SELECT COUNT(*) FROM catalogo_usuario WHERE contem_spoiler = 1')->fetchColumn();

            $notasRows = $pdo->query('SELECT FLOOR(nota) AS n, COUNT(*) AS total FROM catalogo_usuario WHERE nota IS NOT NULL GROUP BY FLOOR(nota)')->fetchAll(PDO::FETCH_KEY_PAIR);
            $distribuicaoNotas = [];
            $notaMaisFrequente = 0;
            $maiorQtdNota = 0;
            for ($n = 1; $n <= 10; $n++) {
                $qtd = (int) ($notasRows[$n] ?? 0);
                $distribuicaoNotas[$n] = $qtd;
                if ($qtd > $maiorQtdNota) {
                    $maiorQtdNota = $qtd;
                    $notaMaisFrequente = $n;
                }
            }

            $formatosRows = $pdo->query('SELECT formato, COUNT(*) AS total FROM catalogo_usuario GROUP BY formato')->fetchAll(PDO::FETCH_KEY_PAIR);
            $statusRows = $pdo->query('SELECT status, COUNT(*) AS total FROM catalogo_usuario GROUP BY status')->fetchAll(PDO::FETCH_KEY_PAIR);

            $genRows = $pdo->query("SELECT generos FROM catalogo_usuario WHERE generos != ''")->fetchAll(PDO::FETCH_COLUMN);
            $contagemGen = [];
            $totalTagsGen = 0;
            foreach ($genRows as $linha) {
                foreach (explode(',', (string) $linha) as $g) {
                    $g = trim($g);
                    if ($g !== '') {
                        $contagemGen[$g] = ($contagemGen[$g] ?? 0) + 1;
                        $totalTagsGen++;
                    }
                }
            }
            arsort($contagemGen);
            $topGeneros = [];
            foreach (array_slice($contagemGen, 0, 6, true) as $nomeGen => $qtd) {
                $topGeneros[] = [
                    'nome' => $nomeGen,
                    'total' => $qtd,
                    'percentual' => $totalTagsGen > 0 ? round(($qtd / $totalTagsGen) * 100, 1) : 0,
                ];
            }

            $topObrasRows = $pdo->query("
                SELECT tmdb_id, tipo_midia, COUNT(*) AS total, ROUND(COALESCE(AVG(nota), 0), 1) AS media_nota
                FROM catalogo_usuario
                GROUP BY tmdb_id, tipo_midia
                ORDER BY total DESC, media_nota DESC
                LIMIT 5
            ")->fetchAll();

            $topObras = [];
            foreach ($topObrasRows as $o) {
                try {
                    $det = fetchTmdb($pdo, "/{$o['tipo_midia']}/{$o['tmdb_id']}");
                    $titulo = $det['title'] ?? $det['name'] ?? "#{$o['tmdb_id']}";
                    $img = $det['poster_path'] ?? $det['backdrop_path'] ?? '';
                } catch (Throwable) {
                    $titulo = "#{$o['tmdb_id']}";
                    $img = '';
                }
                $topObras[] = [
                    'tmdb_id' => (int) $o['tmdb_id'],
                    'tipo_midia' => $o['tipo_midia'],
                    'titulo' => $titulo,
                    'poster' => $img ? "https://image.tmdb.org/t/p/w200{$img}" : '',
                    'total' => (int) $o['total'],
                    'media_nota' => (float) $o['media_nota'],
                ];
            }

            jsonResponse([
                'usuarios_ativos_30d' => $ativos,
                'obras_catalogadas' => $obras,
                'avaliacoes_publicadas' => $avaliacoes,
                'nota_media_geral' => $mediaGeral,
                'nota_mais_frequente' => $notaMaisFrequente,
                'com_opiniao_pct' => $avaliacoes > 0 ? round(($comOpiniao / $avaliacoes) * 100, 1) : 0,
                'spoilers_pct' => $comOpiniao > 0 ? round(($comSpoiler / $comOpiniao) * 100, 1) : 0,
                'distribuicao_notas' => array_values($distribuicaoNotas),
                'por_formato' => [
                    'filme' => (int) ($formatosRows['filme'] ?? 0),
                    'serie' => (int) ($formatosRows['serie'] ?? 0),
                    'animacao' => (int) ($formatosRows['animacao'] ?? 0),
                    'documentario' => (int) ($formatosRows['documentario'] ?? 0),
                ],
                'por_status' => [
                    'assistindo' => (int) ($statusRows['assistindo'] ?? 0),
                    'assistido' => (int) ($statusRows['assistido'] ?? 0),
                    'pretendo' => (int) ($statusRows['pretendo'] ?? 0),
                    'reassistido' => (int) ($statusRows['reassistido'] ?? 0),
                    'abandonado' => (int) ($statusRows['abandonado'] ?? 0),
                ],
                'top_generos' => $topGeneros,
                'top_obras' => $topObras,
            ]);

        case 'admin_dashboard':
            exigirAdmin($pdo);

            $novos30d = (int) $pdo->query('SELECT COUNT(*) FROM usuarios WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY)')->fetchColumn();
            $novosAnt = (int) $pdo->query('SELECT COUNT(*) FROM usuarios WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 60 DAY) AND criado_em < DATE_SUB(NOW(), INTERVAL 30 DAY)')->fetchColumn();
            $ativos30d = (int) $pdo->query("SELECT COUNT(*) FROM usuarios WHERE status_conta = 'ativa' AND ultima_atividade >= DATE_SUB(NOW(), INTERVAL 30 DAY)")->fetchColumn();
            $abertas = (int) $pdo->query("SELECT COUNT(*) FROM denuncias WHERE status = 'aberta'")->fetchColumn();
            $resolvidas = (int) $pdo->query("SELECT COUNT(*) FROM denuncias WHERE status = 'resolvida'")->fetchColumn();

            $serie = function (string $sql) use ($pdo): array {
                $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_KEY_PAIR);
                $pontos = [];
                for ($i = 11; $i >= 0; $i--) {
                    $dia = (new DateTimeImmutable('-' . ($i * 2) . ' days'))->format('Y-m-d');
                    $pontos[] = (int) ($rows[$dia] ?? 0);
                }
                return $pontos;
            };

            $serieNovos = $serie('SELECT DATE(criado_em) AS d, COUNT(*) FROM usuarios WHERE criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY d');
            $serieAtivos = $serie('SELECT DATE(ultima_atividade) AS d, COUNT(*) FROM usuarios WHERE ultima_atividade >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY d');
            $serieAbertas = $serie("SELECT DATE(criado_em) AS d, COUNT(*) FROM denuncias WHERE status = 'aberta' AND criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY d");
            $serieResolvidas = $serie("SELECT DATE(criado_em) AS d, COUNT(*) FROM denuncias WHERE status = 'resolvida' AND criado_em >= DATE_SUB(NOW(), INTERVAL 30 DAY) GROUP BY d");

            $retencao = $pdo->query("
                SELECT
                    DATE_FORMAT(criado_em, '%m/%Y') AS mes,
                    ROUND(SUM(CASE WHEN ultima_atividade >= DATE_ADD(criado_em, INTERVAL 1 DAY) THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 1) AS taxa
                FROM usuarios
                WHERE status_conta != 'anonimizada'
                GROUP BY DATE_FORMAT(criado_em, '%Y-%m'), DATE_FORMAT(criado_em, '%m/%Y')
                ORDER BY DATE_FORMAT(criado_em, '%Y-%m') DESC
                LIMIT 6
            ")->fetchAll();

            $stmtSize = $pdo->prepare('SELECT COALESCE(SUM(data_length + index_length), 0) FROM information_schema.tables WHERE table_schema = ?');
            $stmtSize->execute([DB_NAME]);
            $bancoBytes = (int) $stmtSize->fetchColumn();

            $stmtAudSize = $pdo->prepare("SELECT COALESCE(data_length + index_length, 0) FROM information_schema.tables WHERE table_schema = ? AND table_name = 'auditoria'");
            $stmtAudSize->execute([DB_NAME]);
            $auditoriaBytes = (int) $stmtAudSize->fetchColumn();

            $somarDir = static function (string $dir): int {
                if (!is_dir($dir)) {
                    return 0;
                }
                $total = 0;
                foreach (glob($dir . '/*') ?: [] as $f) {
                    if (is_file($f)) {
                        $total += filesize($f) ?: 0;
                    }
                }
                return $total;
            };

            $cacheBytes = $somarDir(CACHE_DIR);
            $midiaBytes = $somarDir(__DIR__ . '/uploads');

            $ultimaSinc = 'Nunca';
            if (is_dir(CACHE_DIR)) {
                $arqs = glob(CACHE_DIR . '/*.json') ?: [];
                if ($arqs) {
                    $mtimes = array_map('filemtime', $arqs);
                    $ultimaSinc = date('d/m/Y • H:i', (int) max($mtimes));
                }
            }

            $recJson = $pdo->query("SELECT valor FROM configuracoes_sistema WHERE chave = 'tmdb_recursos'")->fetchColumn();
            $funcJson = $pdo->query("SELECT valor FROM configuracoes_sistema WHERE chave = 'funcionalidades'")->fetchColumn();
            $varNovos = $novosAnt > 0 ? round((($novos30d - $novosAnt) / $novosAnt) * 100, 1) : 100.0;

            jsonResponse([
                'novos_usuarios_30d' => $novos30d,
                'variacao_novos' => $varNovos,
                'usuarios_ativos_30d' => $ativos30d,
                'denuncias_abertas' => $abertas,
                'denuncias_resolvidas' => $resolvidas,
                'series' => [
                    'novos' => $serieNovos,
                    'ativos' => $serieAtivos,
                    'abertas' => $serieAbertas,
                    'resolvidas' => $serieResolvidas,
                ],
                'retencao' => array_reverse($retencao),
                'ultima_sincronizacao' => $ultimaSinc,
                'armazenamento' => [
                    'midia' => $midiaBytes,
                    'mysql' => max(0, $bancoBytes - $auditoriaBytes),
                    'cache' => $cacheBytes,
                    'auditoria' => $auditoriaBytes,
                    'total' => $midiaBytes + $bancoBytes + $cacheBytes,
                ],
                'cache_ttl' => obterCacheTtl($pdo),
                'tmdb_recursos' => json_decode((string) ($recJson ?: '[]'), true),
                'funcionalidades' => json_decode((string) ($funcJson ?: '[]'), true),
            ]);

        case 'admin_denuncias':
            exigirAdmin($pdo);
            $st = $pdo->prepare('SELECT d.*, u.username AS denunciante FROM denuncias d JOIN usuarios u ON u.id = d.denunciante_id WHERE d.status = ? ORDER BY d.criado_em DESC');
            $st->execute([$_GET['status'] ?? 'aberta']);
            jsonResponse($st->fetchAll());

        case 'admin_julgar_denuncia':
            $adm = exigirAdmin($pdo);
            $in = lerJson();
            $denunciaId = (int) ($in['denuncia_id'] ?? 0);
            $resolucao = (string) ($in['resolucao'] ?? 'ignorar');

            $st = $pdo->prepare('SELECT * FROM denuncias WHERE id = ?');
            $st->execute([$denunciaId]);
            $den = $st->fetch();
            if (!$den) {
                jsonResponse(['error' => 'Denúncia não encontrada.'], 404);
            }

            if ($den['tipo_alvo'] === 'perfil' && in_array($resolucao, ['suspender', 'banir'], true)) {
                $novoStatus = $resolucao === 'banir' ? 'banida' : 'suspensa';
                $pdo->prepare('UPDATE usuarios SET status_conta = ?, session_version = session_version + 1 WHERE id = ?')
                    ->execute([$novoStatus, $den['alvo_id']]);
            }

            $pdo->prepare("UPDATE denuncias SET status = 'resolvida', resolucao = ? WHERE id = ?")
                ->execute([$resolucao, $denunciaId]);
            registrarAuditoria($pdo, (int) $adm['id'], 'Julgamento de denúncia', "Denúncia #{$denunciaId}: {$resolucao}");
            jsonResponse(['ok' => true]);

        case 'admin_contas':
            exigirAdmin($pdo);
            jsonResponse($pdo->query('SELECT id, username, nome, is_admin, status_conta, ultima_atividade, ultimo_ip FROM usuarios ORDER BY ultima_atividade DESC')->fetchAll());

        case 'admin_acao_conta':
            $adm = exigirAdmin($pdo);
            $in = lerJson();
            $alvoId = (int) ($in['usuario_id'] ?? 0);
            $tipoAcao = (string) ($in['tipo'] ?? '');

            if ($alvoId === (int) $adm['id']) {
                jsonResponse(['error' => 'Você não pode alterar o próprio status ou permissão.'], 400);
            }

            if ($tipoAcao === 'suspender') {
                $pdo->prepare("UPDATE usuarios SET status_conta = 'suspensa', session_version = session_version + 1 WHERE id = ?")->execute([$alvoId]);
            } elseif ($tipoAcao === 'banir') {
                $pdo->prepare("UPDATE usuarios SET status_conta = 'banida', session_version = session_version + 1 WHERE id = ?")->execute([$alvoId]);
            } elseif ($tipoAcao === 'reativar') {
                $pdo->prepare("UPDATE usuarios SET status_conta = 'ativa' WHERE id = ?")->execute([$alvoId]);
            } elseif ($tipoAcao === 'promover') {
                $pdo->prepare('UPDATE usuarios SET is_admin = 1 WHERE id = ?')->execute([$alvoId]);
            } elseif ($tipoAcao === 'rebaixar') {
                $pdo->prepare('UPDATE usuarios SET is_admin = 0 WHERE id = ?')->execute([$alvoId]);
            } else {
                jsonResponse(['error' => 'Ação desconhecida.'], 400);
            }

            registrarAuditoria($pdo, (int) $adm['id'], "Ação administrativa: {$tipoAcao}", "Usuário #{$alvoId}");
            jsonResponse(['ok' => true]);

        case 'admin_auditoria':
            exigirAdmin($pdo);
            $where = [];
            $params = [];

            if (empty($_GET['completo'])) {
                $where[] = 'a.criado_em >= DATE_SUB(NOW(), INTERVAL 7 DAY)';
            } else {
                if (!empty($_GET['data_ini'])) {
                    $where[] = 'a.criado_em >= ?';
                    $params[] = $_GET['data_ini'] . ' 00:00:00';
                }
                if (!empty($_GET['data_fim'])) {
                    $where[] = 'a.criado_em <= ?';
                    $params[] = $_GET['data_fim'] . ' 23:59:59';
                }
                if (!empty($_GET['usuario'])) {
                    $where[] = 'u.username LIKE ?';
                    $params[] = '%' . ltrim(trim((string) $_GET['usuario']), '@') . '%';
                }
                if (!empty($_GET['tipo']) && $_GET['tipo'] !== 'Todas as ações') {
                    $where[] = 'a.acao LIKE ?';
                    $params[] = '%' . $_GET['tipo'] . '%';
                }
            }

            $sql = 'SELECT a.*, u.username, u.avatar_url FROM auditoria a LEFT JOIN usuarios u ON u.id = a.usuario_id';
            if ($where) {
                $sql .= ' WHERE ' . implode(' AND ', $where);
            }
            $sql .= ' ORDER BY a.criado_em DESC LIMIT 200';

            $st = $pdo->prepare($sql);
            $st->execute($params);
            jsonResponse($st->fetchAll());

        case 'admin_config_cache':
            $adm = exigirAdmin($pdo);
            $ttl = max(60, (int) (lerJson()['cache_ttl'] ?? 900));
            $pdo->prepare("INSERT INTO configuracoes_sistema (chave, valor) VALUES ('cache_ttl', ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)")->execute([(string) $ttl]);
            registrarAuditoria($pdo, (int) $adm['id'], 'Alteração de cache TMDb', "TTL={$ttl}s");
            jsonResponse(['ok' => true, 'cache_ttl' => $ttl]);

        case 'admin_limpar_cache':
            $adm = exigirAdmin($pdo);
            $removidos = 0;
            if (is_dir(CACHE_DIR)) {
                foreach (glob(CACHE_DIR . '/*.json') ?: [] as $f) {
                    if (@unlink($f)) {
                        $removidos++;
                    }
                }
            }
            registrarAuditoria($pdo, (int) $adm['id'], 'Sincronização TMDb (limpeza de cache)', "{$removidos} arquivos removidos");
            jsonResponse(['ok' => true, 'removidos' => $removidos]);

        case 'admin_salvar_recursos':
            $adm = exigirAdmin($pdo);
            $recursos = lerJson()['recursos'] ?? [];
            $pdo->prepare("INSERT INTO configuracoes_sistema (chave, valor) VALUES ('tmdb_recursos', ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)")
                ->execute([json_encode(array_values($recursos), JSON_UNESCAPED_UNICODE)]);
            registrarAuditoria($pdo, (int) $adm['id'], 'Atualização de recursos TMDb', count($recursos) . ' recursos ativos');
            jsonResponse(['ok' => true]);

        case 'admin_nova_funcionalidade':
            $adm = exigirAdmin($pdo);
            $in = lerJson();
            $nome = trim((string) ($in['nome'] ?? ''));
            $rota = trim((string) ($in['rota'] ?? ''));
            if ($nome === '') {
                jsonResponse(['error' => 'Informe o nome da funcionalidade.'], 400);
            }

            $atual = json_decode((string) ($pdo->query("SELECT valor FROM configuracoes_sistema WHERE chave = 'funcionalidades'")->fetchColumn() ?: '[]'), true);
            $atual[] = ['nome' => $nome, 'rota' => $rota, 'criada_em' => date('Y-m-d H:i:s')];

            $pdo->prepare("INSERT INTO configuracoes_sistema (chave, valor) VALUES ('funcionalidades', ?) ON DUPLICATE KEY UPDATE valor = VALUES(valor)")
                ->execute([json_encode($atual, JSON_UNESCAPED_UNICODE)]);
            registrarAuditoria($pdo, (int) $adm['id'], 'Nova funcionalidade registrada', $nome);
            jsonResponse(['ok' => true]);

        default:
            jsonResponse(['error' => 'Ação inválida'], 400);
    }
} catch (Throwable $e) {
    jsonResponse(['error' => $e->getMessage()], 500);
}
