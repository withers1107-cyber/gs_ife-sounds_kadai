<?php
require __DIR__ . '/db.php';
$pdo = db();

// ブックマーク音をトラックにする。なければ全音を使う
$stmt = $pdo->query(
    'SELECT s.* FROM sounds s INNER JOIN bookmarks b ON b.sound_id = s.id ORDER BY b.created_at'
);
$sounds = $stmt->fetchAll();
if (!$sounds) {
    $sounds = $pdo->query('SELECT * FROM sounds ORDER BY created_at')->fetchAll();
}

// パターン読み込み指定（patterns.php から ?pattern=ID）
$pattern = null;
if (!empty($_GET['pattern'])) {
    $stmt = $pdo->prepare('SELECT * FROM patterns WHERE id = ?');
    $stmt->execute([(int)$_GET['pattern']]);
    $pattern = $stmt->fetch() ?: null;
}
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>シーケンサー | 生活音ブックマーク</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>シーケンサー</h1>
  <nav>
    <a href="index.php">音の一覧</a>
    <a href="upload.php">音を登録</a>
    <a href="bookmarks.php">ブックマーク</a>
    <a href="sequencer.php">シーケンサー</a>
    <a href="patterns.php">パターン</a>
  </nav>
</header>
<main>
  <?php if (!$sounds): ?>
    <p>音がまだありません。<a href="upload.php">生活音を登録</a>してから開いてね。</p>
  <?php else: ?>
    <div class="controls">
      <button id="play">▶ 再生</button>
      <button id="stop">■ 停止</button>
      <label>BPM <input type="number" id="bpm" min="40" max="240" value="<?= $pattern ? (int)$pattern['bpm'] : 100 ?>"></label>
      <button id="clear">全部消す</button>
    </div>
    <div id="grid"></div>
    <form id="save-form" class="form">
      <label>パターン名
        <input type="text" id="pattern-title" maxlength="100" required
               value="<?= $pattern ? h($pattern['title']) : '' ?>" placeholder="例: 雨の日のループ">
      </label>
      <button type="submit">パターンを保存</button>
      <span id="save-message"></span>
    </form>
  <?php endif; ?>
</main>
<script>
window.SOUNDS = <?= json_encode(array_map(function ($s) {
    return ['id' => (int)$s['id'], 'title' => $s['title'], 'file_path' => $s['file_path']];
}, $sounds), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
window.SAVED_PATTERN = <?= $pattern ? $pattern['data'] : 'null' ?>;
window.CSRF_TOKEN = '<?= h(csrf_token()) ?>';
</script>
<script src="sequencer.js"></script>
</body>
</html>
