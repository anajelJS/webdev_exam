<?php

session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';
require_once '../classes/moderation.php';

$auth = new Auth();
$moderation = new Moderation($pdo);

$auth->requireAdmin($pdo);
$auth->requirePost();
$auth->validateCsrf();

$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
$stickyAction = $_POST['sticky_action'] ?? '';

if (!$postId || $postId < 1) {
    exit("Invalid post ID.");
}

if ($stickyAction !== 'pin' && $stickyAction !== 'unpin') {
    exit("Invalid sticky action.");
}

$query = $pdo->prepare(
    "SELECT id, image, isSticky
     FROM post
     WHERE id = ?"
);

$query->execute([$postId]);

$post = $query->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    exit("Post not found.");
}

$image = trim((string) ($post['image'] ?? ''));

if ($stickyAction === 'pin' && $image === '') {
    exit("Only posts with an image can be pinned.");
}

$success = $moderation->setPostSticky($postId, $stickyAction === 'pin');

if (!$success) {
    exit("Unable to update this sticky post.");
}

header("Location: index.php?page=posts");
exit();
