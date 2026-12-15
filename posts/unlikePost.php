<?php
session_start();

require_once "../includes/connection.php";
require_once "../classes/like.php";
require_once "../classes/auth.php";

$auth = new Auth();
$wantsJson = isset($_POST['ajax']) && $_POST['ajax'] === '1';

if ($wantsJson) {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'unauthorized']);
        exit();
    }

    $banReason = $auth->checkBanStatus($pdo, (int) $_SESSION['user_id']);

    if ($banReason !== null) {
        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['banMessage'] = $banReason;

        http_response_code(403);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'banned']);
        exit();
    }
} else {
    $auth->requireLogin($pdo);
}

$auth->requirePost();
$auth->validateCsrf();

$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);

if ($postId === false || $postId === null || $postId <= 0) {
    if ($wantsJson) {
        http_response_code(400);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'invalid_post']);
        exit();
    }

    http_response_code(400);
    exit("Invalid post ID.");
}

$userId = (int) $_SESSION['user_id'];

$like = new Like($pdo);
$like->unlikePost($userId, $postId);

$liked = $like->hasLiked($userId, $postId);
$likeCount = $like->countLikes($postId);

if ($wantsJson) {
    if ($liked) {
        http_response_code(500);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => 'update_failed']);
        exit();
    }

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'ok' => true,
        'liked' => false,
        'likeCount' => $likeCount,
        'postId' => $postId,
    ]);
    exit();
}

if (($_POST['return_to'] ?? '') === 'post') {
    header("Location: viewPost.php?id=" . $postId);
} else {
    header("Location: ../home.php#post-" . $postId);
}

exit();
