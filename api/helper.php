<?php
require_once __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

function body() {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    return is_array($json) ? $json : $_POST;
}

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function fail($msg, $code = 400) {
    respond(['error' => $msg], $code);
}

function make_token($payload) {
    $b64 = base64_encode(json_encode($payload));
    $sig = hash_hmac('sha256', $b64, JWT_SECRET);
    return $b64 . '.' . $sig;
}

function verify_token($token) {
    if (!$token || strpos($token, '.') === false) return null;
    [$b64, $sig] = explode('.', $token, 2);
    if (!hash_equals(hash_hmac('sha256', $b64, JWT_SECRET), $sig)) return null;
    $payload = json_decode(base64_decode($b64), true);
    if (!$payload || (isset($payload['exp']) && $payload['exp'] < time())) return null;
    return $payload;
}

function normalize_role($role) {
    $role = strtoupper(trim((string)$role));
    return in_array($role, ['WARGA', 'WARGA/MASYARAKAT', 'NASABAH'], true) ? 'MASYARAKAT' : $role;
}

function current_user($roles = []) {
    $header = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if (!$header && function_exists('getallheaders')) {
        foreach (getallheaders() as $name => $value) {
            if (strcasecmp($name, 'Authorization') === 0) { $header = $value; break; }
        }
    }
    $token = str_starts_with($header, 'Bearer ') ? substr($header, 7) : null;
    $payload = verify_token($token);
    
    if (!$payload) fail('Sesi tidak valid atau telah berakhir. Silakan masuk kembali.', 401);
    $payload['role'] = normalize_role($payload['role'] ?? '');
    if ($roles && !in_array($payload['role'], array_map('normalize_role', $roles), true)) fail('Akses ditolak', 403);

    if (isset($payload['exp']) && $payload['exp'] - time() < 14 * 86400) {
        $payload['exp'] = time() + 30 * 86400;
        header('X-Auth-Token: ' . make_token($payload));
    }
    
    return $payload;
}
