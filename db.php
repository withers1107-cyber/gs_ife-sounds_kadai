<?php
// 本番ではエラー詳細を画面に出さない（開発中は 1 にしてよい）
ini_set('display_errors', '0');
error_reporting(E_ALL);

// セッション（CSRFトークン用）。HTTPS前提で secure を付ける
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'samesite' => 'Lax',
    ]);
    session_start();
}

// DB接続（PDO）。SQLは必ずプリペアドステートメントで実行する
function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }
    $config = require __DIR__ . '/config.php';
    $dsn = 'mysql:host=' . $config['db_host']
        . ';dbname=' . $config['db_name']
        . ';charset=utf8mb4';
    $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

// 表示用エスケープ（XSS対策）
function h($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// CSRFトークン発行
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// CSRFトークン確認（合わなければ止める）
function csrf_check(): void
{
    $token = $_POST['csrf_token'] ?? '';
    // JSON送信の場合はヘッダーから受け取る
    if ($token === '' && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
        $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
    }
    if (!hash_equals($_SESSION['csrf_token'] ?? '', (string)$token)) {
        http_response_code(403);
        exit('不正なリクエストです');
    }
}
