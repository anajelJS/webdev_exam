<?php
require_once __DIR__ . '/includes/connection.php';
require_once __DIR__ . '/classes/platformInfo.php';

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$columns = $pdo->query("SHOW COLUMNS FROM platformInfo")->fetchAll(PDO::FETCH_ASSOC);
$row = $pdo->query("SELECT id, theme, CHAR_LENGTH(theme) AS themeLength, HEX(theme) AS themeHex FROM platformInfo WHERE id = 1")->fetch(PDO::FETCH_ASSOC);
$theme = (new PlatformInfo($pdo))->getTheme();

echo json_encode([
    'columns' => array_column($columns, 'Field'),
    'row' => $row,
    'getTheme' => $theme,
], JSON_PRETTY_PRINT);
