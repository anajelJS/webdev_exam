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

<body>

<?php
$status = $_GET['status'] ?? '';

if ($status === 'taken') {
    echo "<p>This username is already taken. Please choose another.</p>";
} elseif ($status === 'name') {
    echo "<p>First and last name must each be between 1 and 255 characters.</p>";
} elseif ($status === 'username') {
    echo "<p>Username must be 3 to 30 characters and use only letters, numbers, and underscores.</p>";
} elseif ($status === 'email') {
    echo "<p>Enter a valid email address.</p>";
} elseif ($status === 'gender') {
    echo "<p>Select a gender.</p>";
} elseif ($status === 'password') {
    echo "<p>Password must be at least 8 characters and no more than 72 bytes.</p>";
}
?>
    <h1>Create account</h1>
    <form action="createAccount.php" method="post"> <br>
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
        >
        <input type="text" name="fName" placeholder="First name"> <br>
        <input type="text" name="lName" placeholder="Last name"> <br>
        <input type="text" name="username" placeholder="Username"> <br>
        <input type="radio" name="gender" value="male"> Male
        <input type="radio" name="gender" value="female"> Female
        <input type="radio" name="gender" value="other"> Other <br>
        <input type="email" name="email" placeholder="Email"> <br>
        <input type="password" name="password" placeholder="Password"> <br>

        <div class="honeypot" aria-hidden="true">
        <label for="website">Website</label>
        <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" name="createAccount">Create account</button>
    </form>

    <a href="login.php">Already have an account? Log in</a>

</body>

</html>
