<?php
// Cloudflare Turnstile のキー。サイトキーは画面に出る。シークレットキーはサーバーだけで使う。
define('TURNSTILE_SITEKEY', '0x4AAAAAAG1MksyG6QDEIY-w');
define('TURNSTILE_SECRET', '0x4AAAAAAG1Mkp6haj9TrhaLAUBPOQ4GZ5c');

function turnstile_verify($token) {
    if ($token === '' || TURNSTILE_SITEKEY === '' || TURNSTILE_SECRET === '') {
        return false;
    }

    $payload = http_build_query(array(
        'secret' => TURNSTILE_SECRET,
        'response' => $token,
        'remoteip' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
    ));
    $body = false;

    if (function_exists('curl_init')) {
        $ch = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_POSTFIELDS => $payload,
        ));
        $body = curl_exec($ch);
        curl_close($ch);
    } elseif (ini_get('allow_url_fopen')) {
        $context = stream_context_create(array(
            'http' => array(
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $payload,
                'timeout' => 10,
            ),
        ));
        $body = file_get_contents('https://challenges.cloudflare.com/turnstile/v0/siteverify', false, $context);
    }

    $result = json_decode($body ? $body : '', true);
    return !empty($result['success']);
}
