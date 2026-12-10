<?php

session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once "../includes/connection.php";
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

require_once '../classes/auth.php';

$auth = new Auth();
$auth->requireLogin($pdo);

require_once '../includes/theme.php';

$growumBase = '../';
$growumNav = 'profile';

$page = $_GET['page'] ?? 'main';
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Account settings | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="g-body g-has-tabbar">

<?php include __DIR__ . '/../includes/components/siteHeader.php'; ?>

<main id="main" class="g-main g-main--narrow">

    <a class="g-backlink" href="../userProfile/profile.php">
        <span class="g-ico g-ico--back" aria-hidden="true"></span>
        Back to profile
    </a>

    <div class="g-page-head">
        <h1>Account settings</h1>
    </div>

    <!-- update username status message-------------------------------------------------------------------------------------------------------------------------------------- -->
    <?php
        $status = $_GET['status'] ?? '';

        if ($status === 'updated') {
            echo '<p class="g-notice g-notice--success">Username updated successfully!</p>';
        } elseif ($status === 'invalid') {
            echo '<p class="g-notice g-notice--error">Please enter a valid username.</p>';
        } elseif ($status === 'failed') {
            echo '<p class="g-notice g-notice--error">Username update failed.</p>';
        } elseif ($status === 'taken') {
            echo '<p class="g-notice g-notice--error">This username is already taken. Please choose another.</p>';
        }
        ?>

    <ul class="g-menu" aria-label="Settings">
        <li>
            <a class="g-menu__item<?= $page === 'username' ? ' is-current' : '' ?>" href="settings.php?page=username"<?php if ($page === 'username'): ?> aria-current="page"<?php endif; ?>>
                <span class="g-ico g-ico--profile" aria-hidden="true"></span>
                Change username
            </a>
        </li>
        <li>
            <a class="g-menu__item<?= $page === 'password' ? ' is-current' : '' ?>" href="settings.php?page=password"<?php if ($page === 'password'): ?> aria-current="page"<?php endif; ?>>
                <span class="g-ico g-ico--lock" aria-hidden="true"></span>
                Change password
            </a>
        </li>
        <li>
            <a class="g-menu__item g-menu__item--danger<?= $page === 'delete' ? ' is-current' : '' ?>" href="settings.php?page=delete"<?php if ($page === 'delete'): ?> aria-current="page"<?php endif; ?>>
                <span class="g-ico g-ico--delete" aria-hidden="true"></span>
                Delete account
            </a>
        </li>
    </ul>

    <!-- change username / password / delete account logic-------------------------------------------------------------------------------------------------------------- -->
    <?php
    switch ($page) {
        case 'username':
            echo '<section class="g-card g-panel">';
            include 'changeUsername.php';
            echo '</section>';
            break;

        case 'password':
            echo '<section class="g-card g-panel">';
            include 'changePassword.php';
            echo '</section>';
            break;

        case 'delete':
            echo '<section class="g-card g-panel g-panel--danger">';
            include 'deleteAccount.php';
            echo '</section>';
            break;
    }
    ?>

    <div class="g-actions">
        <a class="g-btn g-btn--ghost" href="../home.php">
            <span class="g-ico g-ico--home" aria-hidden="true"></span>
            Back
        </a>
    </div>

</main>

<?php include __DIR__ . '/../includes/components/siteFooter.php'; ?>

</body>

</html>
