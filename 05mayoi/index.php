<?php
// index.html を読み、「読んでみる」枠だけをブログの最新記事に差し替えて返す。
// 差し替えできないときは index.html の記事をそのまま出す。
$html = file_get_contents(__DIR__ . '/index.html');
require __DIR__ . '/related.php';
$block = shigopita_related_block('mayoi', 'lp05');
if ($block !== null) {
    $html = preg_replace_callback(
        '/<!-- related:start -->.*?<!-- related:end -->/s',
        function () use ($block) { return $block; },
        $html,
        1
    );
}
header('Content-Type: text/html; charset=UTF-8');
echo $html;
