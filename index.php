<?php
require __DIR__ . '/db.php';
$pdo = db();

// 削除（確認画面を経由してPOSTで来る）
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT file_path FROM sounds WHERE id = ?');
    $stmt->execute([$id]);
    $sound = $stmt->fetch();
    if ($sound) {
        $stmt = $pdo->prepare('DELETE FROM sounds WHERE id = ?');
        $stmt->execute([$id]);
        $path = __DIR__ . '/' . $sound['file_path'];
        if (is_file($path)) {
            unlink($path);
        }
    }
    header('Location: index.php');
    exit;
}

// 検索（キーワードをタイトル・タグ・説明から探す）
$keyword = trim($_GET['q'] ?? '');
if ($keyword !== '') {
    $stmt = $pdo->prepare(
        'SELECT s.*, (b.id IS NOT NULL) AS bookmarked
         FROM sounds s LEFT JOIN bookmarks b ON b.sound_id = s.id
         WHERE s.title LIKE ? OR s.tags LIKE ? OR s.description LIKE ?
         ORDER BY s.created_at DESC'
    );
    $like = '%' . $keyword . '%';
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query(
        'SELECT s.*, (b.id IS NOT NULL) AS bookmarked
         FROM sounds s LEFT JOIN bookmarks b ON b.sound_id = s.id
         ORDER BY s.created_at DESC'
    );
}
$sounds = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>LIFE SOUNDS GOOD</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>LIFE SOUNDS GOOD</h1>
  <nav>
    <a href="index.php">音の一覧</a>
    <a href="upload.php">音を登録</a>
    <a href="bookmarks.php">ブックマーク</a>
    <a href="sequencer.php">シーケンサー</a>
    <a href="patterns.php">パターン</a>
  </nav>
</header>
<main>
  <form method="get" class="search">
    <input type="search" name="q" value="<?= h($keyword) ?>" placeholder="キーワード・タグで検索">
    <button type="submit">検索</button>
  </form>

  <?php if (!$sounds): ?>
    <p>音がまだありません。<a href="upload.php">最初の音を登録</a>してみよう。</p>
  <?php endif; ?>

  <div class="cards">
  <?php foreach ($sounds as $sound): ?>
    <article class="card">
      <h2><?= h($sound['title']) ?></h2>
      <?php if ($sound['tags']): ?><p class="tags"><?= h($sound['tags']) ?></p><?php endif; ?>
      <?php if ($sound['description']): ?><p><?= h($sound['description']) ?></p><?php endif; ?>
      <audio controls src="<?= h($sound['file_path']) ?>"></audio>
      <div class="actions">
        <button class="bookmark-btn" data-id="<?= (int)$sound['id'] ?>">
          <?= $sound['bookmarked'] ? '★ ブックマーク済み' : '☆ ブックマーク' ?>
        </button>
        <form method="post" onsubmit="return confirm('この音を削除しますか？');">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$sound['id'] ?>">
          <button type="submit" class="danger">削除</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</main>
<script>
// ブックマーク切替（fetchでAPIを呼ぶ）
document.querySelectorAll('.bookmark-btn').forEach(function (btn) {
  btn.addEventListener('click', async function () {
    const res = await fetch('api/bookmark.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-CSRF-Token': '<?= h(csrf_token()) ?>'
      },
      body: 'sound_id=' + encodeURIComponent(btn.dataset.id)
    });
    const data = await res.json();
    btn.textContent = data.bookmarked ? '★ ブックマーク済み' : '☆ ブックマーク';
  });
});
</script>
</body>
</html>
