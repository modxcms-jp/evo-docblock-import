<?php

require_once MODX_CORE_PATH . 'element_properties.class.inc.php';

/**
 * プラグインの編集画面の「DocBlock から取り込む」ボタンと、取り込んだ @properties の保存。
 *
 * 名前・説明・イベント・カテゴリーは docblock-import.js が画面の欄に入れ、本体の保存の処理が保存する。
 * プロパティの定義は画面に欄が無いので、@properties の行を hidden で送り、保存のあとに DB の行へ入れる。
 */
final class DocblockImport
{
    private const DIR = 'assets/plugins/docblock-import/';

    private const TEXTS = [
        'ja' => [
            'button' => 'DocBlock から取り込む',
            'none' => 'コードに DocBlock がありません。',
            'done' => 'DocBlock の内容を画面に入れました。保存すると反映されます。',
            'unknown' => 'DocBlock の内容を画面に入れました。次のイベントはこのサイトに無いため、選択していません: ',
        ],
        'en' => [
            'button' => 'Import from DocBlock',
            'none' => 'The code has no DocBlock.',
            'done' => 'The form has been filled in from the DocBlock. Save to apply the changes.',
            'unknown' => 'The form has been filled in from the DocBlock. These events do not exist on this site and were not selected: ',
        ],
    ];

    public static function button(): string
    {
        if (manager()->isElementFormReadOnly('plugin')) {
            return '';
        }
        $texts = self::TEXTS[config('manager_language')] ?? self::TEXTS['en'];
        $script = self::DIR . 'docblock-import.js';

        return sprintf(
            '<input type="hidden" name="docblock_properties" value="%s">'
            . '<button type="button" id="docblockImport" hidden data-none="%s" data-done="%s" data-unknown="%s">%s</button>'
            . '<script src="%s"></script>',
            hsc(self::restoredProperties()),
            hsc($texts['none']),
            hsc($texts['done']),
            hsc($texts['unknown']),
            hsc($texts['button']),
            hsc(MODX_BASE_URL . $script . '?v=' . filemtime(MODX_BASE_PATH . $script))
        );
    }

    /**
     * @properties の行（&名前=ラベル;型;値 …）を、プロパティの定義として保存する。
     * manifest.json とつながっているプラグインは、manifest.json が定義を決めるので変えない。
     */
    public static function saveProperties(int $id, string $legacy): void
    {
        $definitions = EvoElementProperties::fromLegacy(trim($legacy), null)['definitions'];
        if (!$definitions) {
            return;
        }
        $row = db()->table('site_plugins')->where('id', $id)->first(['manifest_path', 'properties']);
        if (!$row || (string) $row['manifest_path'] !== '') {
            return;
        }

        // 今の設定値は残す。新しい既定値と同じものは、値を持たせず既定値に任せる
        $values = EvoElementProperties::carryOverValues((string) $row['properties'], $definitions);
        foreach ($values as $name => $value) {
            $definition = $definitions[$name] ?? [];
            if (array_key_exists('default', $definition)
                && EvoElementProperties::sameValue($definition['type'], $value, $definition['default'])) {
                unset($values[$name]);
            }
        }
        db()->table('site_plugins')->where('id', $id)->update([
            'properties' => EvoElementProperties::encode($values, $definitions),
        ]);
    }

    /** 入力エラーで編集画面に戻ったときの、送信済みの @properties の行 */
    private static function restoredProperties(): string
    {
        global $content;

        $value = is_array($content) ? ($content['docblock_properties'] ?? '') : '';
        return is_string($value) ? $value : '';
    }
}
