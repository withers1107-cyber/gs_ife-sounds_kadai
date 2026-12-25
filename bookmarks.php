<?php
require __DIR__ . '/db.php';

// ブックマークした音だけを一覧表示
$stmt = db()->query(
    'SELECT s.* FROM sounds s
     INNER JOIN bookmarks b ON b.sound_id = s.id
     ORDER BY b.created_at DESC'
);
$sounds = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ブックマーク | 生活音ブックマーク</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>ブックマーク</h1>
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
    <p>ブックマークはまだありません。<a href="index.php">音の一覧</a>から追加してみよう。</p>
  <?php else: ?>
    <p><a class="button" href="sequencer.php">ブックマークの音でシーケンサーを開く</a></p>
    <div class="cards">
    <?php foreach ($sounds as $sound): ?>
      <article class="card">
        <h2><?= h($sound['title']) ?></h2>
        <?php if ($sound['tags']): ?><p class="tags"><?= h($sound['tags']) ?></p><?php endif; ?>
        <?php if ($sound['description']): ?><p><?= h($sound['description']) ?></p><?php endif; ?>
        <audio controls src="<?= h($sound['file_path']) ?>"></audio>
        <div class="actions">
          <button class="bookmark-btn" data-id="<?= (int)$sound['id'] ?>">★ ブックマーク済み</button>
        </div>
      </article>
    <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>
<script>
document.querySelectorAll('.bookmark-btn').forEach(function (btn) {
  btn.addEventListener('click', async function () {
    await fetch('api/bookmark.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/x-www-form-urlencoded',
        'X-CSRF-Token': '<?= h(csrf_token()) ?>'
      },
      body: 'sound_id=' + encodeURIComponent(btn.dataset.id)
    });
    location.reload();
  });
});
</script>
</body>
</html>
