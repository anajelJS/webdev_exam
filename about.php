<?php
session_start();

require_once 'includes/connection.php';
require_once 'includes/theme.php';
require_once 'classes/platformInfo.php';

$platformInfo = null;

if (isset($pdo) && $pdo instanceof PDO) {
    $platform = new PlatformInfo($pdo);
    $platformInfo = $platform->get();
}

$growumBase = '';
$growumNav = 'about';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About | Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="g-body g-has-tabbar">

    <?php include 'includes/components/siteHeader.php'; ?>

    <main id="main" class="g-main">

        <?php include 'includes/components/aboutContent.php'; ?>

        <div class="g-actions">
            <a class="g-btn g-btn--ghost" href="index.php">
                <span class="g-ico g-ico--home" aria-hidden="true"></span>
                Home
            </a>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a class="g-btn" href="home.php">Feed</a>
            <?php else: ?>
                <a class="g-btn" href="login.php">Log in</a>
            <?php endif; ?>
        </div>

    </main>

    <?php include 'includes/components/siteFooter.php'; ?>

</body>

</html>
