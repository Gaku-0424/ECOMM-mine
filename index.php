<?php 

session_start();

require __DIR__ . '/Language.php';
require __DIR__ . '/function.php';

// ボタンが押されたとき
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $chosen = is_string($_POST['language'] ?? null) ? $_POST['language'] : '';
    Language::set($chosen);

    header('Location: ' . $_SERVER['REQUEST_URI']);
    exit;
}

$language = Language::getCurrent();
$translate = require __DIR__ . '/lang/' . $language . '.php';

$next = $language === 'ja' ? 'en' : 'ja';

?>

<h1><?= __('site.title') ?></h1>
<p><?= __('nav.home') ?> / <?= __('nav.cart') ?></p>

<form method="POST">
    <input type="hidden" name="language" value="<?= $next ?>">
    <button type="submit"><?= $next === 'ja' ? '日本語' : 'English' ?></button>
</form>