<?php
session_start();

require_once "../includes/connection.php";
require_once "../classes/comment.php";
require_once "../classes/auth.php";
require_once "../classes/rateLimit.php";

$auth = new Auth();
$rateLimit = new RateLimit($pdo);

$auth->requireLogin($pdo);
$auth->requirePost();
$auth->validateCsrf();

$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);

if ($postId === false || $postId === null || $postId <= 0) {
    http_response_code(400);
    exit("Invalid post ID.");
}


$content = $_POST['content'] ?? '';

if (!is_string($content)) {
    http_response_code(400);
    exit("Invalid comment.");
}

$content = trim($content);

if ($content === '' || mb_strlen($content, 'UTF-8') > 1000) {
    http_response_code(400);
    exit("Comment must contain between 1 and 1000 characters.");
}


$userId = (int) $_SESSION['user_id'];

if ($rateLimit->countUserComments($userId, 10) >= 15) {
    exit("You have reached the limit of 15 comments and replies every 10 minutes. Please wait and try again.");
}

$comment = new Comment($pdo);

$parentCommentId = filter_input(
    INPUT_POST,
    'parent_comment_id',
    FILTER_VALIDATE_INT
);

if ($parentCommentId !== null) {

    if ($parentCommentId === false || $parentCommentId <= 0) {
        http_response_code(400);
        exit("Invalid parent comment ID.");
    }

    if (!$comment->isValidParentComment($parentCommentId, $postId)) {
        http_response_code(400);
        exit("Invalid parent comment.");
    }
}

$comment->addComment(
    $userId,
    $postId,
    $content,
    $parentCommentId
);


if (($_POST['return_to'] ?? '') === 'post') {
    header("Location: viewPost.php?id=" . $postId);
} else {
    header("Location: ../home.php#post-" . $postId);
}

exit();
