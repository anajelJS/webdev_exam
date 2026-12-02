<?php

session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';
require_once '../classes/moderation.php';

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$auth = new Auth();
$moderation = new Moderation($pdo);

$auth->requireAdmin($pdo);
$auth->requirePost();
$auth->validateCsrf();

$userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';

if (!$userId || $userId < 1) {
    exit("Invalid user ID.");
}

if ($userId === (int) $_SESSION['user_id']) {
    exit("You cannot change this account.");
}

$query = $pdo->prepare(
    "SELECT role.name
     FROM userAccount
     INNER JOIN role
         ON userAccount.role_id = role.id
     WHERE userAccount.id = ?"
);

$query->execute([$userId]);
$role = $query->fetchColumn();

if ($role === false) {
    exit("User not found.");
}

if ($role === 'admin') {
    exit("This account is protected.");
}

$actorId = (int) $_SESSION['user_id'];

switch ($action) {
    case 'bio':
        $bio = $_POST['bio'] ?? null;

        if (!is_string($bio)) {
            exit("Invalid biography.");
        }

        $bio = trim($bio);

        if (mb_strlen($bio, 'UTF-8') > 500) {
            header("Location: index.php?page=editUser&id=" . $userId . "&status=bioinvalid");
            exit();
        }

        $success = $moderation->updateUserBio($userId, $actorId, $bio);
        $status = 'bio';
        break;

    case 'username':
        $username = $_POST['username'] ?? null;

        if (!is_string($username)) {
            exit("Invalid username.");
        }

        $username = trim($username);

        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
            header("Location: index.php?page=editUser&id=" . $userId . "&status=usernameinvalid");
            exit();
        }

        try {
            $success = $moderation->updateUsername($userId, $actorId, $username);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                header("Location: index.php?page=editUser&id=" . $userId . "&status=taken");
                exit();
            }

            exit("Unable to update the username.");
        }

        $status = 'username';
        break;

    case 'removePicture':
        $success = $moderation->removeProfilePicture($userId, $actorId);

        if (!$success) {
            header("Location: index.php?page=editUser&id=" . $userId . "&status=nopicture");
            exit();
        }

        $status = 'removed';
        break;

    default:
        exit("Invalid action.");
}

if (!$success) {
    exit("Unable to update this user.");
}

header("Location: index.php?page=editUser&id=" . $userId . "&status=" . $status);
exit();
