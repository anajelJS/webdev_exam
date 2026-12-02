<?php

session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';
require_once '../classes/platformInfo.php';

$auth = new Auth();
$platformInfo = new PlatformInfo($pdo);

$auth->requireAdmin($pdo);
$auth->requirePost();
$auth->validateCsrf();

$theme = $_POST['theme'] ?? null;

if (!is_string($theme) || ($theme !== 'light' && $theme !== 'dark')) {
    exit("Invalid theme.");
}

$success = $platformInfo->updateTheme($theme);

if (!$success) {
    exit("Unable to save the theme.");
}

header("Location: index.php?page=appearance&status=saved");
exit();
