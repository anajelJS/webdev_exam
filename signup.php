<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once 'includes/connection.php';
require_once 'includes/theme.php';
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create account | Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="g-body g-page-auth">

<main id="main" class="g-auth">

<div class="g-auth__card">

    <span class="g-auth__mark" aria-hidden="true"></span>
    <h1 class="g-auth__title">Create account</h1>
    <p class="g-auth__subtitle">Plant a little corner of your own</p>

<?php
$status = $_GET['status'] ?? '';

if ($status === 'taken') {
    echo '<p class="g-notice g-notice--error">This username is already taken. Please choose another.</p>';
} elseif ($status === 'name') {
    echo '<p class="g-notice g-notice--error">First and last name must each be between 1 and 255 characters.</p>';
} elseif ($status === 'username') {
    echo '<p class="g-notice g-notice--error">Username must be 3 to 30 characters and use only letters, numbers, and underscores.</p>';
} elseif ($status === 'email') {
    echo '<p class="g-notice g-notice--error">Enter a valid email address.</p>';
} elseif ($status === 'emailTaken') {
    echo '<p class="g-notice g-notice--error">An account with this email address already exists.</p>';
} elseif ($status === 'gender') {
    echo '<p class="g-notice g-notice--error">Select a gender.</p>';
} elseif ($status === 'password') {
    echo '<p class="g-notice g-notice--error">Password must be at least 8 characters and no more than 72 bytes.</p>';
}
?>
    <form class="g-form" action="createAccount.php" method="post">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >
        <div class="g-auth__row g-auth__row--2">
            <div class="g-field">
                <label for="signup-fName">First name</label>
                <input type="text" id="signup-fName" name="fName" placeholder="First name" autocomplete="given-name">
            </div>
            <div class="g-field">
                <label for="signup-lName">Last name</label>
                <input type="text" id="signup-lName" name="lName" placeholder="Last name" autocomplete="family-name">
            </div>
        </div>
        <div class="g-field">
            <label for="signup-username">Username</label>
            <input type="text" id="signup-username" name="username" placeholder="Username" autocomplete="username">
            <span class="g-field__hint">3–30 characters: letters, numbers and underscores.</span>
        </div>
        <fieldset class="g-choice-group">
            <legend>Gender</legend>
            <label class="g-choice"><input type="radio" name="gender" value="male"> Male</label>
            <label class="g-choice"><input type="radio" name="gender" value="female"> Female</label>
            <label class="g-choice"><input type="radio" name="gender" value="other"> Other</label>
        </fieldset>
        <div class="g-field">
            <label for="signup-email">Email</label>
            <input type="email" id="signup-email" name="email" placeholder="Email" autocomplete="email">
        </div>
        <div class="g-field">
            <label for="signup-password">Password</label>
            <input type="password" id="signup-password" name="password" placeholder="Password" autocomplete="new-password">
            <span class="g-field__hint">At least 8 characters.</span>
        </div>

        <div class="honeypot" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" name="createAccount" class="g-btn--block g-btn--leafy">Create account</button>
    </form>

    <p class="g-auth__alt">Already have an account? <a href="login.php">Log in</a></p>

</div>

<div class="g-auth__hills" aria-hidden="true"></div>

</main>

</body>

</html>
