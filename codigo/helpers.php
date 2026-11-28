<?php
declare(strict_types=1);

function obterIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
}

function registrarAuditoria(PDO $pdo, ?int $usuarioId, string $acao, string $detalhes = ''): void
{
    $stmt = $pdo->prepare('INSERT INTO auditoria (usuario_id, acao, detalhes, ip) VALUES (?, ?, ?, ?)');
    $stmt->execute([$usuarioId, $acao, $detalhes, obterIp()]);
}

function validarComplexidadeSenha(string $senha): bool
{
    return strlen($senha) >= 8
        && preg_match('/[A-Z]/', $senha)
        && preg_match('/[a-z]/', $senha)
        && preg_match('/\d/', $senha)
        && preg_match('/[^a-zA-Z0-9]/', $senha);
}

function contemNomeImproprio(string $texto): bool
{
    $normalizado = mb_strtolower($texto, 'UTF-8');
    return (bool) preg_match('/\b(admin|root|suporte|ofensa1|ofensa2|palavrao|nazista|racista)\b/iu', $normalizado);
}

function validarCpf(string $cpf): bool
{
    $cpf = preg_replace('/\D+/', '', $cpf);
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
        return false;
    }
    for ($t = 9; $t < 11; $t++) {
        $soma = 0;
        for ($c = 0; $c < $t; $c++) {
            $soma += (int) $cpf[$c] * (($t + 1) - $c);
        }
        $digito = ((10 * $soma) % 11) % 10;
        if ((int) $cpf[$t] !== $digito) {
            return false;
        }
    }
    return true;
}

function calcularIdade(?string $dataNascimento): int
{
    if (!$dataNascimento) {
        return 0;
    }
    try {
        return (new DateTimeImmutable($dataNascimento))->diff(new DateTimeImmutable('today'))->y;
    } catch (Throwable) {
        return 0;
    }
}

function formatarTempoTela(int $minutos): array
{
    $seg = $minutos * 60;
    $dias = intdiv($seg, 86400);
    $seg %= 86400;
    $horas = intdiv($seg, 3600);
    $seg %= 3600;
    $mins = intdiv($seg, 60);
    $segs = $seg % 60;

    return [
        'dias' => $dias,
        'horas' => $horas,
        'minutos' => $mins,
        'segundos' => $segs,
        'texto' => "{$dias}d {$horas}h {$mins}m {$segs}s",
    ];
}

function calcularSintonia(PDO $pdo, int $userA, int $userB): ?array
{
    $stmt = $pdo->prepare("
        SELECT a.nota AS nota_a, b.nota AS nota_b
        FROM catalogo_usuario a
        INNER JOIN catalogo_usuario b
            ON a.tmdb_id = b.tmdb_id AND a.tipo_midia = b.tipo_midia
        WHERE a.usuario_id = ? AND b.usuario_id = ?
          AND a.nota IS NOT NULL AND b.nota IS NOT NULL
    ");
    $stmt->execute([$userA, $userB]);
    $comuns = $stmt->fetchAll();

    $qtd = count($comuns);
    if ($qtd < 5) {
        return null;
    }

    $somaDif = 0.0;
    foreach ($comuns as $c) {
        $somaDif += abs((float) $c['nota_a'] - (float) $c['nota_b']);
    }
    $indice = max(0, min(100, round((1 - (($somaDif / $qtd) / 9)) * 100, 1)));

    return ['obras_em_comum' => $qtd, 'sintonia_percentual' => $indice];
}

function verificarConquistas(PDO $pdo, int $usuarioId): void
{
    $filmes = (int) $pdo->query("SELECT COUNT(*) FROM catalogo_usuario WHERE usuario_id = {$usuarioId} AND formato = 'filme' AND status IN ('assistido','reassistido')")->fetchColumn();
    $avaliacoes = (int) $pdo->query("SELECT COUNT(*) FROM catalogo_usuario WHERE usuario_id = {$usuarioId} AND nota IS NOT NULL")->fetchColumn();
    $episodios = (int) $pdo->query("SELECT COUNT(*) FROM episodios_assistidos WHERE usuario_id = {$usuarioId}")->fetchColumn();

    $regras = [
        [$filmes >= 1, 'primeiro_filme', 'Primeiro Filme', 'medalha'],
        [$filmes >= 100, 'cem_filmes', 'Primeiros 100 filmes', 'medalha'],
        [$episodios >= 10, 'maratonista', 'Maratonista', 'namecard'],
        [$avaliacoes >= 10, 'critico_cult', 'Crítico Cult', 'banner'],
    ];

    $stmt = $pdo->prepare('INSERT IGNORE INTO conquistas_usuario (usuario_id, codigo, titulo, tipo) VALUES (?, ?, ?, ?)');
    foreach ($regras as [$condicao, $codigo, $titulo, $tipo]) {
        if ($condicao) {
            $stmt->execute([$usuarioId, $codigo, $titulo, $tipo]);
        }
    }
}

function anonimizarContaLgpd(PDO $pdo, int $usuarioId): void
{
    $pdo->beginTransaction();
    try {
        $alias = 'anonimo_' . bin2hex(random_bytes(4));
        $pdo->prepare("
            UPDATE usuarios
            SET username = ?, nome = 'Usuário Anônimo', email = ?, senha_hash = '',
                cpf = NULL, data_nascimento = '1900-01-01', genero = NULL,
                bio = '', status_texto = '', avatar_url = '', banner_url = '',
                status_conta = 'anonimizada', session_version = session_version + 1,
                tmdb_mirror_id = NULL, tmdb_mirror_pass_enc = NULL, tmdb_session_id = NULL
            WHERE id = ?
        ")->execute([$alias, "{$alias}@anonimo.local", $usuarioId]);

        $pdo->prepare('DELETE FROM amizades WHERE solicitante_id = ? OR destinatario_id = ?')->execute([$usuarioId, $usuarioId]);
        $pdo->prepare('DELETE FROM listas WHERE usuario_id = ?')->execute([$usuarioId]);
        $pdo->prepare('UPDATE catalogo_usuario SET opiniao = NULL, contem_spoiler = 0 WHERE usuario_id = ?')->execute([$usuarioId]);

        registrarAuditoria($pdo, null, 'Exclusão de conta (LGPD)', "Conta #{$usuarioId} anonimizada.");
        $pdo->commit();
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}