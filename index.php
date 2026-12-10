<?php

session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit;
}

require_once 'includes/connection.php';
require_once 'includes/theme.php';

?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="g-body g-page-auth">

    <main id="main" class="g-auth">

        <div class="g-auth__card">

            <span class="g-auth__mark" aria-hidden="true"></span>
            <h1 class="g-auth__title">Growum</h1>

            <p class="g-auth__subtitle">Better content. Better day.</p>

            <div class="g-landing__buttons">
                <a class="g-btn g-btn--block g-btn--leafy" href="signup.php">Create account</a>
                <a class="g-btn g-btn--block g-btn--ghost" href="login.php">Log in</a>
                <a class="g-btn g-btn--block g-btn--quiet" href="about.php">About</a>
            </div>

            <p class="g-landing__quote">Grow your profile, nurture your life</p>

            <span class="g-auth__vignette" aria-hidden="true"></span>

            <p class="g-auth__tagline">Intentional social media for a kinder, calmer online world.</p>

        </div>

        <div class="g-auth__hills" aria-hidden="true"></div>

    </main>

</body>

</html>