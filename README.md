# LIFE SOUNDS GOOD

生活音を録音・アップロードして、パターンを作成・再生するPHPアプリです。

Basic認証
sounds/1107

## ファイル構成

```text
.
├── schema.sql          テーブル作成用SQL
├── config.sample.php   DB接続情報のひな形
├── db.php              PDO接続・CSRF・エスケープ
├── index.php           音の一覧・検索・試聴・削除
├── upload.php          音の登録（アップロード検証つき）
├── bookmarks.php       ブックマーク一覧
├── sequencer.php       シーケンサー画面
├── sequencer.js        Web Audio APIで再生
├── patterns.php        保存パターン一覧
├── api/
│   ├── bookmark.php    ブックマーク追加／解除
│   └── pattern.php     パターン保存／読み込み／削除
├── uploads/            音声ファイル置き場（.htaccess入り）
├── .htaccess           config.php保護・Indexes無効
└── style.css
```


