# Snap-Link(URL短縮アプリ)

Laravel を用いて開発した **URL短縮アプリ** です。  
オリジナルURLを短縮し、リダイレクト・コピーが行える、実用性を意識したWebアプリケーションです。

CRUD / MVC の理解を深めることを目的にしつつ、  
「実際に使われること」を想定した機能設計・UI改善にもこだわりました。

---

## 📌 概要

- 長いURLを短いコードに変換
- 短縮URLから元のURLへリダイレクト
- 短縮URLの作成・編集・削除（CRUD）
- クリック数のカウント
- 有効期限付きURL
- URLコピー機能
- フラッシュメッセージによるUX改善

---

## 🛠 技術スタック

### 言語
- PHP 8.x

### フレームワーク
- Laravel 12.x

### フロントエンド
- Blade（Laravel標準テンプレート）
- Tailwind CSS

### ライブラリ / ツール
- **simple-qrcode**（QRコード生成）
- Laravel Breeze（認証機能）
- Docker / Laravel Sail
- MySQL
- Git / GitHub

### その他
- MVCアーキテクチャ
- RESTfulなCRUD設計
- storage:link を利用した画像公開

---

## 🧩 CRUD / MVC の対応関係

### MVC構成

| 役割 | 対応箇所 |
|----|----|
| Model | `App\Models\ShortUrl` |
| View | `resources/views/short-urls/*.blade.php` |
| Controller | `App\Http\Controllers\ShortUrlController`<br>`RedirectController` |

---

### CRUD対応

| 処理 | メソッド | 内容 |
|----|----|----|
| Create | `create`, `store` | 短縮URL作成 |
| Read | `index`, `show` | 一覧・詳細表示 |
| Update | `edit`, `update` | 短縮URL編集 |
| Delete | `destroy` | 短縮URL削除 |

---

## ✨ こだわって実装した機能

### 1. ユーザー指定 or 自動生成の短縮コード
- ユーザーが任意の短縮コードを指定可能
- 未指定時は **可読性を意識したランダムコード** を自動生成
- 重複チェックを実装

### 2. 有効期限付きURL
- 期限切れの場合は **410 Gone** を返却
- 実運用を想定した設計

### 3. UX改善
- フラッシュメッセージの共通化
- コピーボタン（Clipboard API）
- モーダル表示によるQRコード確認
- Tailwind CSS によるUI調整

---

## 🚀 使い方

1. トップページから短縮URLを作成
2. 作成された短縮コードをクリック or コピー
3. `/s/{short_code}` にアクセスすると元URLへリダイレクト
4. 編集・削除も一覧画面から操作可能

---

## ⚙ セットアップ方法（コピペでOK）

### 1. リポジトリをクローン
```bash
git clone https://github.com/yourname/url-shortener.git
cd url-shortener
2. 環境変数設定
bash
コードをコピーする
cp .env.example .env
3. Docker起動（Laravel Sail）
bash
コードをコピーする
./vendor/bin/sail up -d
4. 依存関係インストール
bash
コードをコピーする
./vendor/bin/sail composer install
./vendor/bin/sail npm install && ./vendor/bin/sail npm run build
5. アプリキー生成
bash
コードをコピーする
./vendor/bin/sail php artisan key:generate
6. マイグレーション
bash
コードをコピーする
./vendor/bin/sail php artisan migrate
7. ストレージ公開（QRコード用）
bash
コードをコピーする
./vendor/bin/sail php artisan storage:link
