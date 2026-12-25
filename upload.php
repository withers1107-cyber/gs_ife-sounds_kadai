<?php
require __DIR__ . '/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $title = trim($_POST['title'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $file = $_FILES['sound'] ?? null;

    // 許可する拡張子とMIMEタイプ
    $allowed = [
        'mp3' => ['audio/mpeg', 'audio/mp3'],
        'wav' => ['audio/wav', 'audio/x-wav', 'audio/wave'],
        'm4a' => ['audio/mp4', 'audio/x-m4a', 'audio/m4a'],
    ];
    $maxSize = 10 * 1024 * 1024; // 10MB

    if ($title === '') {
        $error = 'タイトルを入力してください';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $error = '音声ファイルを選んでください';
    } elseif ($file['size'] > $maxSize) {
        $error = 'ファイルは10MB以下にしてください';
    } else {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$ext]) || !in_array($mime, $allowed[$ext], true)) {
            $error = 'mp3 / wav / m4a の音声ファイルだけ登録できます';
        } else {
            // ファイル名はランダム化して保存する
            $filename = bin2hex(random_bytes(16)) . '.' . $ext;
            $relativePath = 'uploads/' . $filename;
            if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $relativePath)) {
                $error = 'ファイルの保存に失敗しました';
            } else {
                $stmt = db()->prepare(
                    'INSERT INTO sounds (title, file_path, tags, description) VALUES (?, ?, ?, ?)'
                );
                $stmt->execute([$title, $relativePath, $tags, $description]);
                header('Location: index.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>音を登録 | 生活音ブックマーク</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>音を登録</h1>
  <nav>
    <a href="index.php">音の一覧</a>
    <a href="upload.php">音を登録</a>
    <a href="bookmarks.php">ブックマーク</a>
    <a href="sequencer.php">シーケンサー</a>
    <a href="patterns.php">パターン</a>
  </nav>
</header>
<main>
  <?php if ($error): ?><p class="error"><?= h($error) ?></p><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="form">
    <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
    <label>タイトル
      <input type="text" name="title" maxlength="100" required placeholder="例: 雨音、食器の音">
    </label>
    <label>タグ（カンマ区切り）
      <input type="text" name="tags" maxlength="255" placeholder="例: 雨,夜,自然">
    </label>
    <label>説明
      <textarea name="description" rows="3"></textarea>
    </label>
    <label>音声ファイル（mp3 / wav / m4a、10MB以下）
      <input type="file" name="sound" accept=".mp3,.wav,.m4a,audio/*" required>
    </label>
    <button type="submit">登録する</button>
  </form>
</main>
</body>
</html>
