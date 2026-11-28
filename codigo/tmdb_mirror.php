<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function criptografarSegredo(string $texto): string
{
    $chave = hex2bin(APP_ENC_KEY);
    $iv = random_bytes(12);
    $tag = '';
    $cifrado = openssl_encrypt($texto, 'aes-256-gcm', $chave, OPENSSL_RAW_DATA, $iv, $tag);
    return base64_encode($iv . $tag . $cifrado);
}

function descriptografarSegredo(string $payload): string
{
    $chave = hex2bin(APP_ENC_KEY);
    $dados = base64_decode($payload, true);
    $iv = substr($dados, 0, 12);
    $tag = substr($dados, 12, 16);
    $cifrado = substr($dados, 28);
    return (string) openssl_decrypt($cifrado, 'aes-256-gcm', $chave, OPENSSL_RAW_DATA, $iv, $tag);
}

function gerarCredenciaisEspelho(): array
{
    $idUnico = 'pt_' . bin2hex(random_bytes(8));
    $senhaAleatoria = bin2hex(random_bytes(16)) . 'A!9a';

    return [
        'mirror_id' => $idUnico,
        'mirror_pass_plain' => $senhaAleatoria,
        'mirror_pass_enc' => criptografarSegredo($senhaAleatoria),
    ];
}

function requisicaoTmdb(string $metodo, string $endpoint, ?array $corpo = null): array
{
    $url = TMDB_BASE_URL . $endpoint . (str_contains($endpoint, '?') ? '&' : '?') . 'api_key=' . urlencode(TMDB_API_KEY);
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_CUSTOMREQUEST => $metodo,
        CURLOPT_HTTPHEADER => ['Accept: application/json', 'Content-Type: application/json'],
    ];
    if ($corpo !== null) {
        $opts[CURLOPT_POSTFIELDS] = json_encode($corpo);
    }
    curl_setopt_array($ch, $opts);
    $resp = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);

    if ($resp === false || $code >= 400) {
        throw new RuntimeException($err ?: "Erro TMDb HTTP {$code}");
    }
    return json_decode($resp, true);
}

function criarSessaoConvidadoTmdb(): string
{
    $res = requisicaoTmdb('GET', '/authentication/guest_session/new');
    if (empty($res['guest_session_id'])) {
        throw new RuntimeException('Não foi possível obter sessão de convidado no TMDb.');
    }
    return $res['guest_session_id'];
}