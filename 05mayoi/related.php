<?php
/**
 * ブログ(blog.shigopita.jp)の指定タグの新着記事から、LPの「読んでみる」枠のHTMLを作る。
 * 1時間キャッシュ。取得に失敗したら古いキャッシュ、それも無ければ null（= index.html の記事をそのまま出す）。
 */
function shigopita_related_block($tag, $utmSource, $limit = 6, $ttl = 3600)
{
    $api = 'https://blog.shigopita.jp/wp-json/wp/v2';
    $dir = __DIR__ . '/cache';
    if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
    $cacheFile = $dir . '/related-' . preg_replace('/[^a-z0-9_-]/i', '', $tag) . '.json';

    $cached = null;
    if (is_file($cacheFile)) {
        $cached = json_decode((string)@file_get_contents($cacheFile), true);
        if (is_array($cached) && time() - filemtime($cacheFile) < $ttl) {
            return shigopita_related_render($cached, $utmSource);
        }
    }

    $data = null;
    $tags = shigopita_related_get($api . '/tags?' . http_build_query(['slug' => $tag, '_fields' => 'id,link']));
    if (is_array($tags) && count($tags) > 0) {
        $posts = shigopita_related_get($api . '/posts?' . http_build_query([
            'tags' => $tags[0]['id'], 'per_page' => $limit, 'orderby' => 'date', 'order' => 'desc',
            '_fields' => 'link,title,excerpt,categories',
        ]));
        $cats = shigopita_related_get($api . '/categories?' . http_build_query(['per_page' => 100, '_fields' => 'id,name']));
        if (is_array($posts) && count($posts) > 0) {
            $names = [];
            foreach ((array)$cats as $c) { $names[$c['id']] = $c['name']; }
            $items = [];
            foreach ($posts as $p) {
                $cid = isset($p['categories'][0]) ? $p['categories'][0] : null;
                $items[] = [
                    'link' => $p['link'],
                    'title' => shigopita_related_text($p['title']['rendered']),
                    'excerpt' => shigopita_related_text($p['excerpt']['rendered']),
                    'cat' => ($cid !== null && isset($names[$cid])) ? $names[$cid] : '',
                ];
            }
            $data = ['more' => $tags[0]['link'], 'items' => $items];
        }
    }

    if ($data !== null) {
        @file_put_contents($cacheFile, json_encode($data, JSON_UNESCAPED_UNICODE), LOCK_EX);
        return shigopita_related_render($data, $utmSource);
    }
    if (is_array($cached)) {
        @touch($cacheFile); // 失敗が続いても毎回ブログを叩かないよう、古いものをもう1時間使う
        return shigopita_related_render($cached, $utmSource);
    }
    return null;
}

function shigopita_related_get($url)
{
    $ctx = stream_context_create(['http' => [
        'timeout' => 3, 'ignore_errors' => false,
        'header' => "User-Agent: shigopita-lp\r\nAccept: application/json\r\n",
    ]]);
    $body = @file_get_contents($url, false, $ctx);
    if ($body === false) { return null; }
    $json = json_decode($body, true);
    return is_array($json) ? $json : null;
}

function shigopita_related_text($s)
{
    return trim(html_entity_decode(strip_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function shigopita_related_render($data, $utmSource)
{
    if (empty($data['items'])) { return null; }
    $e = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
    $out = "<!-- related:start -->\n      <ul class=\"reads\">\n";
    foreach ($data['items'] as $it) {
        $link = $it['link'] . (strpos($it['link'], '?') === false ? '?' : '&')
            . 'utm_source=' . rawurlencode($utmSource) . '&utm_content=reads';
        $chip = $it['cat'] !== '' ? '<span class="from">' . $e($it['cat']) . '</span>' : '';
        $out .= '        <li><a class="rd" href="' . $e($link) . '" data-read="reads">' . $chip
            . '<h3>' . $e($it['title']) . '</h3><p>' . $e($it['excerpt']) . '</p>'
            . '<span class="go">記事を読む</span></a></li>' . "\n";
    }
    $out .= "      </ul>\n"
        . '      <a class="reads-more" href="' . $e($data['more']) . '">ブログの記事をもっと見る</a>' . "\n"
        . '      <!-- related:end -->';
    return $out;
}
