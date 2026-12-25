<?php
require __DIR__ . '/db.php';
$patterns = db()->query('SELECT * FROM patterns ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="ja">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>パターン | 生活音ブックマーク</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>保存したパターン</h1>
  <nav>
    <a href="index.php">音の一覧</a>
    <a href="upload.php">音を登録</a>
    <a href="bookmarks.php">ブックマーク</a>
    <a href="sequencer.php">シーケンサー</a>
    <a href="patterns.php">パターン</a>
  </nav>
</header>
<main>
  <?php if (!$patterns): ?>
    <p>パターンはまだありません。<a href="sequencer.php">シーケンサー</a>で作って保存してみよう。</p>
  <?php endif; ?>
  <div class="cards">
  <?php foreach ($patterns as $pattern): ?>
    <article class="card">
      <h2><?= h($pattern['title']) ?></h2>
      <p class="tags">BPM <?= (int)$pattern['bpm'] ?> / <?= h($pattern['created_at']) ?></p>
      <div class="actions">
        <a class="button" href="sequencer.php?pattern=<?= (int)$pattern['id'] ?>">開いて再生</a>
        <form method="post" action="api/pattern.php" onsubmit="return confirm('このパターンを削除しますか？');">
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= (int)$pattern['id'] ?>">
          <button type="submit" class="danger">削除</button>
        </form>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</main>
</body>
</html>
