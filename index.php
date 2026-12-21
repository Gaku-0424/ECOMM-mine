<?php 

session_start();

$supported = ['ja', 'en'];

// ボタンが押されたとき
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chosen = $_POST['language'] ?? '';

    if (in_array($chosen, $supported, true)) {
        $_SESSION['language'] = $chosen;
    }

    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

// 今の言語を決める
$language = $_SESSION['language'] ?? 'en';

if (!in_array($language, $supported, true)) {
    $language = 'en';
}

$translate = require __DIR__ . '/lang/' . $language . '.php';

function __($key) {
    global $translate;

    $keys = explode('.', $key);
    $value = $translate;

    foreach ($keys as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $key;
        }

        $value = $value[$part];
    }

    return $value;
}

$next = $language === 'ja' ? 'en' : 'ja';

?>

<h1><?= __('site.title') ?></h1>
<p><?= __('nav.home') ?> / <?= __('nav.cart') ?></p>

<form method="POST">
    <input type="hidden" name="language" value="<?= $next ?>">
    <button type="submit"><?= $next === 'ja' ? '日本語' : 'English' ?></button>
</form>