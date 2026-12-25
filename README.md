# LIFE SOUNDS GOOD

生活音を録音・アップロードして、パターンを作成・再生するPHPアプリです。

Basic認証
sounds/1107

## ファイル構成

```text
.
├── index.php             # トップページ
├── sequencer.php         # シーケンサー画面
├── sequencer.js          # シーケンサーの操作
├── patterns.php          # パターン管理
├── bookmarks.php         # ブックマーク
├── upload.php            # 音声アップロード
├── db.php                # DB接続、共通処理
├── config.example.php    # DB設定のひな形
├── api/
│   ├── bookmark.php      # ブックマークAPI
│   └── pattern.php       # パターンAPI
├── uploads/              # アップロード先（中身はGit管理対象外）
├── style.css
└── .htaccess
```

## セットアップ

1. PHPとMySQLが使えるWebサーバーにこのプロジェクトを配置します。
2. `config.example.php` をコピーして `config.php` を作成し、DB接続情報を設定します。
3. `uploads/` にWebサーバーが書き込める権限を設定します。
4. Webサーバーでプロジェクトを開きます。

`config.php` と `uploads/` 内のファイルは `.gitignore` でGit管理から除外しています。設定例や`.htaccess`など、アプリのソースと公開に必要なファイルはコミットしてください。

## 必要な環境

- PHP（PDO MySQL拡張を有効化）
- MySQL
- Apache（`.htaccess` を利用する場合）

## DB設定

`config.php` に次の配列を設定します。実際の値はGitHubにコミットしないでください。

```php
return [
    'db_host' => 'your-database-host',
    'db_name' => 'your-database-name',
    'db_user' => 'your-database-user',
    'db_pass' => 'your-database-password',
];
```
