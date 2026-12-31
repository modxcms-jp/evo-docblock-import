# DocBlock Import（evo-docblock-import）

[![Version](https://img.shields.io/badge/version-1.0.0-blue)](assets/plugins/docblock-import/manifest.json)
[![Evolution CMS JP](https://img.shields.io/badge/Evolution%20CMS%20JP-1.4-green)](https://github.com/modxcms-jp/evolution-jp)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

Evolution CMS JP Edition のプラグインの編集画面に、コードの DocBlock から設定を取り込むボタンを追加するプラグインです。

1.3 までは本体にあった機能を、1.4 で本体から分離したものです。1.4 では、プラグインなどの情報を `manifest.json` で管理します。DocBlock の付いた以前のプラグインを、コードを貼り付けて登録するときに使います。

**対応環境：** Evolution CMS JP Edition 1.4.0 以降 / PHP 7.4 以降（1.3 では本体の機能を使えるため、不要です）

[ダウンロード（ZIP）](https://github.com/modxcms-jp/evo-docblock-import/archive/refs/heads/main.zip)

## インストール

1. ダウンロードした ZIP を展開し、`assets/plugins/docblock-import/` フォルダーを、サイトの `assets/plugins/` に配置します。
2. 次のどちらかの方法で登録します。

### インストーラーで登録する

インストーラー（アップデート）を実行し、プラグインの「DocBlock Import」を選びます。

### 管理画面で登録する

1. 新しいプラグインを作成し、プラグイン名に `DocBlock Import` と入力します。
2. プラグインコードに、次のコードを貼り付けます。

    ```php
    include MODX_BASE_PATH . 'assets/plugins/docblock-import/plugin.php';
    ```

3. システムイベントで `OnPluginFormRender` と `OnPluginFormSave` を選び、保存します。

## 使い方

1. プラグインの編集画面で、プラグインコードの欄に DocBlock の付いたコードを貼り付けます。
2. コードの欄の上にある「DocBlock から取り込む」を押します。
3. 名前やイベントなどを確認して、保存します。プロパティは、保存したあとに「プロパティ」タブへ表示されます。

すでに入力してある名前・説明・イベント・カテゴリーは、DocBlock の内容に置き換わります。DocBlock に書かれていない項目は変わりません。

## 取り込む内容

```php
/**
 * プラグインの名前
 *
 * プラグインの説明
 *
 * @internal @events OnDocFormRender,OnDocFormSave
 * @internal @modx_category Manager and Admin
 * @internal @properties &width=幅;int;300 &mode=モード;list;auto,manual;auto
 */
```

| DocBlock | 取り込み先 |
| --- | --- |
| 1 行目 | プラグイン名 |
| 2 行目 | 説明 |
| `@events` | システムイベント |
| `@modx_category` | カテゴリー（無ければ新しいカテゴリーとして入力） |
| `@properties` | プロパティ |

- 読み取るのは、コードの最初の DocBlock だけです。`@version` などのほかのタグは使いません。
- 変更済みのプロパティの値は、取り込んだあとも残ります。
- `manifest.json` で管理されているプラグインのプロパティは変わりません。

## 1.3 の本体の機能との違い

- コードの欄を離れたときではなく、ボタンを押したときに取り込みます。画面で変えた名前やイベントが、意図せず元に戻ることはありません。
- コードを空にしても、名前やイベントは消えません。
- サイトに無いイベントが DocBlock に書かれているときは、その名前を表示します。

## ライセンス

GPL-2.0-or-later
