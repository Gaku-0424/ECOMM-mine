<?php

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
?>