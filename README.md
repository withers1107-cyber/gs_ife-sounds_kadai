## 1.制作アプリのタイトル　　LIFE SOUNDS GOOD

## 2.制作アプリの説明
生活音を集めてブックマークし、16ステップのシーケンサーで音楽にできるWebアプリです。 
MySQL課題として制作しました。

コーヒードリップの波紋をモチーフに、音が水面に落ちて広がるイメージです。

【Basic認証】
sounds/1107

<img width="315" height="686" alt="image" src="https://github.com/user-attachments/assets/b5860292-7667-41e6-86f4-cb33d56da937" />
<img width="312" height="680" alt="image" src="https://github.com/user-attachments/assets/533b01ae-da81-4ae2-b550-391c7dc0f73f" />
<img width="315" height="677" alt="image" src="https://github.com/user-attachments/assets/03530248-6658-4627-ab72-6e00e5806362" />

## 主な機能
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

できること

- 生活音（mp3 / wav / m4a）の登録・一覧・検索・試聴・削除
- 気に入った音のブックマーク（追加／解除）
- ブックマークした音を16ステップのグリッドに置いて再生するシーケンサー
- BPMの調整
- 作ったパターンの保存・読み込み・削除

技術

- PHP / MySQL（PDO、プリペアドステートメント）
markdown
## セキュリティ対策（SQLインジェクション対策）

SQLに外部からの値を渡す処理では、すべてプリペアドステートメント（プレースホルダ）を使用しています。

### 主な使用箇所

* `index.php`（9行目付近）：音声IDによる検索・削除、検索ワードでの絞り込み
* `sequencer.php`（17行目付近）：パターンIDによる検索
* `api/bookmark.php`（16行目付近）：音声・ブックマークの検索・追加・削除
* `api/pattern.php`（8行目付近）：パターンの検索・削除・追加
* `upload.php`（38行目付近）：アップロードした音声情報の登録

- JavaScript（Web Audio APIでシーケンサーの再生）
- さくらサーバーにデプロイ、Basic認証でアクセス制限

$stmt = $pdo->prepare('SELECT file_path FROM sounds WHERE id = ?');


データベース
テーブル	内容
sounds	登録された生活音（タイトル、ファイルパス、タグ、説明）
bookmarks	ブックマークした音
patterns	保存したシーケンサーのパターン（BPMとステップをJSONで保存）

CRUD（登録・表示・更新・削除）を一通り実装しています。

セットアップ

1. MySQLにデータベースを作成し、phpMyAdminで schema.sql を実行する
2. config.sample.php をコピーして config.php にし、DB接続情報を入力する
3. ファイル一式をWeb公開フォルダにアップロードする
4. uploads/ フォルダに書き込み権限を付ける

config.php にはDBパスワードが含まれるため、Gitには含めていません。

セキュリティ

- アップロードは音声ファイル（mp3 / wav / m4a、10MB以下）のみ許可し、拡張子とMIMEタイプを確認
- 保存ファイル名はランダム化し、uploads/ ではスクリプトを実行できないよう .htaccess で制限
- SQLはプリペアドステートメントのみ使用（SQLインジェクション対策）
- 表示は htmlspecialchars でエスケープ（XSS対策）
- フォームにCSRFトークンを実装
- config.php への直接アクセスを .htaccess で拒否
- ログイン機能がないため、公開時はBasic認証でアクセスを制限

## 3.工夫した点・こだわった点
まずは基本的な音のをどう保存するのか、形式の対応などを学ぶことを中心に、日常音が音楽になる可能性について考え
一定のリズムとシンプルな構成を目指しました。

## 4.次回トライしたいこと

- トラックごとの音量・ピッチ調整
- リバーブなどのエフェクト
- ログイン機能と、ユーザーごとのブックマーク・パターン管理
- 曲としての編集、シェア機能をつけれたらいいなと思います。

## 5.備考
学生時代に友人とバイト先でDJイベントを開いた時に、考えなしに、友人や知り合いみんなに来てよと声をかけたら、本当にみんな来てくれて
騒音で迷惑をかけることになったことを思い出しました。
