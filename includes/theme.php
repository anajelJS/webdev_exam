<?php

if (!isset($growumTheme)) {
    $growumTheme = 'light';

    if (isset($pdo) && $pdo instanceof PDO) {
        require_once __DIR__ . '/../classes/platformInfo.php';

        $theme = (new PlatformInfo($pdo))->getTheme();

        if ($theme === 'dark') {
            $growumTheme = 'dark';
        }
    }
}
