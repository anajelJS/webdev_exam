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

<body>

    <h1>Log in</h1>

    <?php if ($status === 'failed'): ?>
        <p>Something went wrong. Please try again.</p>
    <?php elseif ($status === 'limited'): ?>
        <p>Too many login attempts. Please wait 15 minutes and try again.</p>
    <?php endif; ?>

    <form action="loginAccount.php" method="post">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <input type="submit" name="loginAccount" value="Log in">
    </form>

<?php if ($banMessage !== null): ?>

<div class="ban-message">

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

<?php endif; ?>

    <a href="signup.php">Don't have an account? Create account</a>

</body>

</html>