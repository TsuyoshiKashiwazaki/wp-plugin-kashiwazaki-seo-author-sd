# 🚀 Kashiwazaki SEO Author Schema Display

[![WordPress](https://img.shields.io/badge/WordPress-5.8%2B-blue.svg)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-purple.svg)](https://php.net/)
[![License](https://img.shields.io/badge/License-GPL--2.0--or--later-green.svg)](https://www.gnu.org/licenses/gpl-2.0.html)
[![Version](https://img.shields.io/badge/version-1.0.9-blue.svg)](https://github.com/TsuyoshiKashiwazaki/wp-plugin-kashiwazaki-seo-author-sd/releases)

WordPressプラグイン「**Kashiwazaki SEO Author Schema Display**」は、著者カードを記事に表示し、著者情報を含むJSON-LD形式の構造化データを出力します。検索順位やリッチリザルトの表示は保証されません。

## 主な機能

### 🎯 著者情報の自動表示
- **著者カード**: 顔写真、名前、肩書き、所属組織、プロフィール文、SNSリンクを美しく表示
- **表示位置**: 記事上部、記事下部、見出しタグ前、または両方に表示可能
- **レスポンシブ対応**: スマートフォンやタブレットでも適切にレイアウト調整

### 👥 著者タイプ別管理
- **人物 (Person)**: 個人の著者情報（職業、所属組織、プロフィール等）
- **組織 (Organization)**: 組織の情報（組織名、概要、関連リンク等）
- **法人 (Corporation)**: 法人の情報（法人名、事業内容、公式サイト等）

各著者タイプごとに専用のフィールドで管理し、選択されたタイプに応じて適切な情報のみを表示します。

### 📊 Schema.org 対応
- **JSON-LD**: Article、NewsArticle、BlogPosting、WebPageスキーマを自動生成
- **Role構造**: author、editor、supervisor等の役割情報を含む詳細な構造化データ
- **表示内容の確認**: 構造化データは読者がページで確認できる情報に合わせます。

### 🎨 テーマ独立設計
- **スタイル**: 著者ボックス用のスタイルを用意。テーマとの組み合わせによっては調整が必要です。
- **Dashiconsサポート**: WordPressの標準アイコンを使用
- **フォールバック対応**: メディアやアイコンが読み込めない場合の代替表示

### 🖼️ メディアライブラリ連携
- **画像選択**: WordPressメディアライブラリから直接プロフィール画像を選択
- **リアルタイムプレビュー**: 選択した画像を即座にプレビュー表示
- **URL直接入力**: 外部画像URLの直接入力にも対応

### 🔗 SNS・外部リンク対応
- **豊富なアイコン**: 40以上のSNS・サービスに対応したアイコン表示
- **自動判定**: URLから適切なアイコンを自動選択
- **rel属性**: 適切な rel="noopener noreferrer me" を自動付与

## インストール

1. プラグインファイルを `/wp-content/plugins/kashiwazaki-seo-author-sd/` ディレクトリにアップロード
2. WordPress管理画面の「プラグイン」メニューからプラグインを有効化
3. 管理画面の「Kashiwazaki SEO Author Schema Display」から各種設定を行う
4. 各ユーザーのプロフィール画面で著者情報を入力

## 使い方

### 基本設定
1. **表示設定**: 著者カードを表示する投稿タイプと位置を選択
2. **スキーマ設定**: JSON-LDの出力モードと記事タイプを設定
3. **デザイン**: 表示位置やスタイルをカスタマイズ

### 著者情報の入力
1. WordPress管理画面の「ユーザー」からプロフィールを編集
2. 「著者タイプ」を選択（人物/組織/法人）
3. 選択したタイプに応じて表示される専用フィールドに情報を入力
4. メディアライブラリから画像を選択またはURL直接入力

### ショートコード使用
```php
[ksas_author user_id="1"]           // 特定のユーザーIDを指定
[ksas_author author="username"]     // ユーザー名を指定
[ksas_author]                      // 現在の投稿の著者を自動選択
```

## 設定項目

### 表示設定
- **対象投稿タイプ**: post, page, カスタム投稿タイプ
- **表示位置**: 記事上部、記事下部、見出し前、両方
- **表示ページ**: ホームページおよび選択した投稿タイプ

### スキーマ設定
- **構造化データ（スキーマ）**: 「スキーマを出力しない」「author: Person/Org 直埋め込み」「author: Role＋Person/Org 参照（推奨）」「Person/Org 分離参照 (@id 利用)」
- **共通のスキーマタイプ**: 投稿タイプごとの設定で「著者ボックスの表示対象に共通タイプを出力」を選んだ場合に使います。
- **投稿タイプごとの構造化データ**: 著者ボックスの表示対象に共通タイプを出力、Article、NewsArticle、BlogPosting、WebPage、出力しない、から選べます。タイプを明示すると著者ボックスの表示対象とは別に出力できます。
- **投稿ごとの上書き**: 投稿・固定ページなどの編集画面にある「著者スキーマ設定」で、投稿タイプの設定を上書きできます。「構造化データを出力しない」は、このプラグインのJSON-LDと著者ボックスの構造化データを停止します。
- **リンクプロパティ**: author, editor, contributor, creator等

個別設定が投稿タイプの設定より優先されます。「著者ボックスの表示対象に共通タイプを出力」では表示対象に共通タイプを使います。明示的にタイプを選ぶと、固定フロントページを含め著者ボックスの表示設定とは別に出力できます。全体の「スキーマを出力しない」は著者・コンテンツのJSON-LDを止めますが、著者ボックスのMicrodataは従来どおりです。プラグイン情報スキーマは別設定です。投稿タイプや個別設定で「出力しない」を明示すると、このプラグインのJSON-LDと著者ボックスのMicrodataを停止します。

「投稿ページ」に指定した固定ページでは個別設定を選択・保存できません。以前の個別設定は保持され、指定を解除すると再び適用されます。投稿一覧本文のボックスは各記事の著者を使い、投稿ページのJSON-LDは投稿ページとして指定された固定ページの情報を使います。

「Person/Org 分離参照 (@id 利用)」でもコンテンツのJSON-LDが出力され、他プラグインとの重複は自動で回避されません。このモードでpublisherを選ぶと著者を参照するため、サイトの発行者と分けたい場合は別のモードを検討してください。構造化データは読者に見える情報の写しです。著者ボックスを非表示にしてJSON-LDを出力する場合も、同じ著者情報がページ上に見えていることを確認してください。

### 著者フィールド（タイプ別）

#### 人物タイプ
- 表示名、顔写真、職業・肩書き、所属組織
- 別名、連絡先メール、プロフィールリンク
- プロフィール文、SNS・ウェブサイトURL

#### 組織・法人タイプ
- 組織名・法人名、ロゴ画像、代替名
- 連絡先メール、公式サイトURL
- 概要・事業内容、関連リンク

## 対応SNS・サービス

Facebook, X (Twitter), Instagram, LinkedIn, YouTube, Pinterest, GitHub, GitLab, Medium, note.com, Qiita, Zenn, はてなブログ, LINE, TikTok, Discord, Mastodon, Threads, Behance, Dribbble, SoundCloud, Spotify, Amazon, Wikipedia, Google Scholar, Google 検索プロフィール 他40以上

## 技術仕様

- **WordPress**: 5.8以降
- **PHP**: 7.4以降
- **依存関係**: Dashicons（WordPress標準）
- **CSS**: テーマ非依存設計
- **JavaScript**: jQuery（WordPress標準）

## 更新履歴

[CHANGELOG.md](CHANGELOG.md)をご覧ください。

## ライセンス

GPL-2.0-or-later

このプラグインは GNU General Public License v2 またはそれ以降のバージョンの下で配布されています。

## サポート・開発者

**開発者**: 柏崎剛 (Tsuyoshi Kashiwazaki)  
**ウェブサイト**: https://www.tsuyoshikashiwazaki.jp/  
**サポート**: プラグインに関するご質問や不具合報告は、開発者ウェブサイトまでお問い合わせください。

## 貢献

バグ報告、機能提案、プルリクエストを歓迎します。より良いプラグインにするため、皆様のフィードバックをお待ちしています。

---

**Keywords**: WordPress, SEO, Schema.org, JSON-LD, Author, E-A-T, Rich Results, 著者情報, 構造化データ