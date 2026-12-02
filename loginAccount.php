<?php
session_start();
require_once "includes/connection.php";
require_once "classes/auth.php";
require_once "classes/rateLimit.php";

$auth = new Auth();
$rateLimit = new RateLimit($pdo);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$auth->requirePost();
$auth->validateCsrf();

if (!isset($_POST['loginAccount'])) {
    http_response_code(400);
    exit("Please submit the login form.");
}

$username = $_POST['username'] ?? null;
$password = $_POST['password'] ?? null;

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

if (!is_string($ipAddress) || filter_var($ipAddress, FILTER_VALIDATE_IP) === false) {
    header("Location: login.php?status=failed");
    exit();
}

$attemptUsername = '';

if (is_string($username) && $username !== '' && strlen($username) <= 255) {
    $attemptUsername = $username;
}

$ipFailures = $rateLimit->countLoginFailuresByIp($ipAddress, 15);
$pairFailures = $rateLimit->countLoginFailuresByUsernameAndIp(
    $ipAddress,
    $attemptUsername,
    15
);

if ($ipFailures >= 20 || $pairFailures >= 5) {
    header("Location: login.php?status=limited");
    exit();
}

$user = false;

if ($attemptUsername !== '' && is_string($password)) {
    $query = $pdo->prepare("SELECT * FROM userAccount WHERE username = ?");
    $query->execute([$attemptUsername]);
    $user = $query->fetch();
}

if ($user && is_string($password) && password_verify($password, $user['password'])) {

    $banReason = $auth->checkBanStatus($pdo, (int) $user['id']);

    if ($banReason !== null) {
        unset($_SESSION['username'], $_SESSION['user_id']);

        $_SESSION['banMessage'] = $banReason;

        header("Location: login.php");
        exit();
    }

    session_regenerate_id(true);

    $_SESSION['username'] = $username;
    $_SESSION['user_id'] = $user['id'];
    header("Location: home.php");
    exit();
}

$rateLimit->recordLoginFailure($ipAddress, $attemptUsername);

header("Location: login.php?status=failed");
exit();
