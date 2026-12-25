<?php
require dirname(__DIR__) . '/db.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = db();

// 読み込み: GET ?id=ID
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->prepare('SELECT * FROM patterns WHERE id = ?');
    $stmt->execute([(int)($_GET['id'] ?? 0)]);
    $pattern = $stmt->fetch();
    if (!$pattern) {
        http_response_code(404);
        echo json_encode(['error' => 'pattern not found']);
        exit;
    }
    $pattern['data'] = json_decode($pattern['data'], true);
    echo json_encode($pattern, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'method not allowed']);
    exit;
}
csrf_check();

// 削除: フォームから action=delete
if (($_POST['action'] ?? '') === 'delete') {
    $stmt = $pdo->prepare('DELETE FROM patterns WHERE id = ?');
    $stmt->execute([(int)($_POST['id'] ?? 0)]);
    header('Location: ../patterns.php');
    exit;
}

// 保存: JSONボディ {title, bpm, data}
$input = json_decode(file_get_contents('php://input'), true);
$title = trim($input['title'] ?? '');
$bpm = max(40, min(240, (int)($input['bpm'] ?? 100)));
$data = $input['data'] ?? null;
if ($title === '' || !is_array($data)) {
    http_response_code(400);
    echo json_encode(['error' => 'title and data are required']);
    exit;
}
$stmt = $pdo->prepare('INSERT INTO patterns (title, bpm, data) VALUES (?, ?, ?)');
$stmt->execute([$title, $bpm, json_encode($data, JSON_UNESCAPED_UNICODE)]);
echo json_encode(['id' => (int)$pdo->lastInsertId()]);
