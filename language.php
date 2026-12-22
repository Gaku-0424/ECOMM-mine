<?php

class Language {
    public const SUPPORTED = ['ja', 'en'];
    private const DEFAULT = 'en';

    public static function getCurrent(): string {
        $language = $_SESSION['language'] ?? self::DEFAULT;

        if (!in_array($language, self::SUPPORTED, true)) {
            return self::DEFAULT;
        }

        return $language;
    }

    public static function set(string $language): void {
        if (!in_array($language, self::SUPPORTED, true)) {
            return;
        }

        $_SESSION['language'] = $language;
    }
}
?>