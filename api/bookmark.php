<?php
require dirname(__DIR__) . '/db.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST only']);
    exit;
}
csrf_check();

$soundId = (int)($_POST['sound_id'] ?? 0);
$pdo = db();

// 音が存在するか確認
$stmt = $pdo->prepare('SELECT id FROM sounds WHERE id = ?');
$stmt->execute([$soundId]);
if (!$stmt->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'sound not found']);
    exit;
}

// ブックマーク済みなら解除、なければ追加
$stmt = $pdo->prepare('SELECT id FROM bookmarks WHERE sound_id = ?');
$stmt->execute([$soundId]);
if ($stmt->fetch()) {
    $stmt = $pdo->prepare('DELETE FROM bookmarks WHERE sound_id = ?');
    $stmt->execute([$soundId]);
    echo json_encode(['bookmarked' => false]);
} else {
    $stmt = $pdo->prepare('INSERT INTO bookmarks (sound_id) VALUES (?)');
    $stmt->execute([$soundId]);
    echo json_encode(['bookmarked' => true]);
}
