<?php
session_start();

require_once "includes/connection.php";
require_once "classes/auth.php";

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$auth = new Auth();
$auth->requirePost();
$auth->validateCsrf();

if (!isset($_POST['createAccount'])) {
    http_response_code(400);
    exit("Please submit the registration form.");
}

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';

if (!is_string($ipAddress) || filter_var($ipAddress, FILTER_VALIDATE_IP) === false) {
    exit("Registration could not be completed. Please try again.");
}

$query = $pdo->prepare(
    "SELECT COUNT(*) FROM registrationAttempts
     WHERE ipAddress = ?
     AND attemptedAt > NOW() - INTERVAL 10 MINUTE"
);

$query->execute([$ipAddress]);
$attemptCount = $query->fetchColumn();

if ($attemptCount >= 20) {
    exit("Too many registration attempts. Please wait 10 minutes and try again.");
}

$query = $pdo->prepare(
    "INSERT INTO registrationAttempts (ipAddress) VALUES (?)"
);

$query->execute([$ipAddress]);

if (!empty($_POST['website'])) {
    exit("Registration rejected.");
}

$fName = $_POST['fName'] ?? null;
$lName = $_POST['lName'] ?? null;
$username = $_POST['username'] ?? null;
$gender = $_POST['gender'] ?? null;
$email = $_POST['email'] ?? null;
$password = $_POST['password'] ?? null;

if (!is_string($fName) || !is_string($lName)) {
    header("Location: signup.php?status=name");
    exit();
}

$fName = trim($fName);
$lName = trim($lName);

if (
    $fName === '' ||
    $lName === '' ||
    mb_strlen($fName, 'UTF-8') > 255 ||
    mb_strlen($lName, 'UTF-8') > 255
) {
    header("Location: signup.php?status=name");
    exit();
}

if (!is_string($username)) {
    header("Location: signup.php?status=username");
    exit();
}

$username = trim($username);

if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    header("Location: signup.php?status=username");
    exit();
}

if (!is_string($email)) {
    header("Location: signup.php?status=email");
    exit();
}

$email = trim($email);

if (
    $email === '' ||
    mb_strlen($email, 'UTF-8') > 255 ||
    filter_var($email, FILTER_VALIDATE_EMAIL) === false
) {
    header("Location: signup.php?status=email");
    exit();
}

$allowedGenders = ['male', 'female', 'other'];

if (!is_string($gender) || !in_array($gender, $allowedGenders, true)) {
    header("Location: signup.php?status=gender");
    exit();
}

if (!is_string($password)) {
    header("Location: signup.php?status=password");
    exit();
}

if (strlen($password) < 8 || strlen($password) > 72) {
    header("Location: signup.php?status=password");
    exit();
}

$query = $pdo->prepare(
    "SELECT 1 FROM userAccount WHERE email = ? LIMIT 1"
);

$query->execute([$email]);

if ($query->fetchColumn() !== false) {
    header("Location: signup.php?status=emailTaken");
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    $query = $pdo->prepare(
        "INSERT INTO userAccount (fName, lName, username, gender, email, password)
         VALUES (?, ?, ?, ?, ?, ?)"
    );
    $query->execute([$fName, $lName, $username, $gender, $email, $hashedPassword]);
    header("Location: login.php?status=added");
    exit();
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        $duplicateKey = preg_match("/key '([^']*\\.)?email'/i", $e->getMessage()) ? 'emailTaken' : 'taken';
        header("Location: signup.php?status=" . $duplicateKey);
        exit();
    }

    exit("The account could not be created. Please try again.");
}
