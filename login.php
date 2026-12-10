<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$banMessage = $_SESSION['banMessage'] ?? null;

unset($_SESSION['banMessage']);

$status = $_GET['status'] ?? '';

require_once 'includes/connection.php';
require_once 'includes/theme.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Log in | Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="g-body g-page-auth">

<main id="main" class="g-auth">

<div class="g-auth__card">

    <span class="g-auth__mark" aria-hidden="true"></span>
    <h1 class="g-auth__title">Growum</h1>
    <p class="g-auth__subtitle">A slower space to grow together</p>

    <h2 class="g-visually-hidden">Log in</h2>

    <?php if ($status === 'failed'): ?>
        <p class="g-notice g-notice--error">Something went wrong. Please try again.</p>
    <?php elseif ($status === 'limited'): ?>
        <p class="g-notice g-notice--error">Too many login attempts. Please wait 15 minutes and try again.</p>
    <?php endif; ?>

<?php if ($banMessage !== null): ?>

<div class="ban-message g-notice g-notice--error">
<div>

    <h3>Your account has been suspended.</h3>

    <p>
        <strong>Reason for suspension:</strong>
    </p>

    <p>
        <?= htmlspecialchars($banMessage, ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        If you believe this was a mistake,
        please contact Growum support.
    </p>

</div>
</div>

<?php endif; ?>

    <form class="g-form" action="loginAccount.php" method="post">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >
        <div class="g-input-icon">
            <span class="g-ico g-ico--profile" aria-hidden="true"></span>
            <label class="g-visually-hidden" for="login-username">Username</label>
            <input type="text" id="login-username" name="username" placeholder="Username" autocomplete="username">
        </div>
        <div class="g-input-icon">
            <span class="g-ico g-ico--lock" aria-hidden="true"></span>
            <label class="g-visually-hidden" for="login-password">Password</label>
            <input type="password" id="login-password" name="password" placeholder="Password" autocomplete="current-password">
        </div>
        <input type="submit" name="loginAccount" value="Log in" class="g-btn--block">
    </form>

    <p class="g-auth__alt">Don't have an account? <a href="signup.php">Create account</a></p>

    <span class="g-auth__vignette" aria-hidden="true"></span>
    <p class="g-auth__tagline">Intentional social media for a kinder, calmer online world.</p>

</div>

<div class="g-auth__hills" aria-hidden="true"></div>

</main>

</body>

</html>