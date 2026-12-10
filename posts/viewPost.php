<?php
session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';
require_once '../classes/like.php';
require_once '../classes/comment.php';

$auth = new Auth();
$auth->requireLogin($pdo);

$like = new Like($pdo);
$comment = new Comment($pdo);

$loggedInUserId = (int) $_SESSION['user_id'];

$postId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (!$postId) {
    http_response_code(400);
    exit("Invalid post ID.");
}


$query = $pdo->prepare(
    "SELECT
        post.id,
        post.user_id,
        post.content,
        post.image,
        post.createdAt,
        userAccount.username,
        userAccount.profilePicture,
        postEngagementView.like_count,
        postEngagementView.comment_count
     FROM post
     INNER JOIN userAccount
         ON post.user_id = userAccount.id
     LEFT JOIN postEngagementView
         ON post.id = postEngagementView.post_id
     WHERE post.id = ?"
);

$query->execute([$postId]);

$post = $query->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    http_response_code(404);
    exit("Post not found.");
}

$hasLiked = $like->hasLiked($loggedInUserId, $postId);
$comments = $comment->getComments($postId);

$likeCount = (int) ($post['like_count'] ?? 0);
$commentCount = (int) ($post['comment_count'] ?? 0);

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../includes/theme.php';
require_once __DIR__ . '/../includes/components/viewHelpers.php';

$growumBase = '../';
$growumNav = 'feed';
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Post | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="g-body g-has-tabbar">

<?php include __DIR__ . '/../includes/components/siteHeader.php'; ?>

<main id="main" class="g-main">

<a class="g-backlink" href="../home.php">
    <span class="g-ico g-ico--back" aria-hidden="true"></span>
    Back to feed
</a>

<h1 class="g-visually-hidden">Post by <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></h1>

<article class="g-post g-post--single">

    <header class="g-post__header">
        <a class="g-post__author" href="../userProfile/profile.php?id=<?= (int) $post['user_id'] ?>">
            <?= growumAvatar($post['profilePicture'] ?? null, $post['username'], '../', 'md', "Author's profile picture") ?>
            <span>
                <span class="g-post__name"><?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></span>
                <small class="g-post__time"><?= htmlspecialchars(growumFormatDate($post['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
            </span>
        </a>
    </header>

    <?php if (trim((string) $post['content']) !== ''): ?>
        <p class="g-post__text"><?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if (!empty($post['image'])): ?>

        <div class="g-post__media">
            <img
                src="../uploads/posts/<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Post image by <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

    <?php endif; ?>

    <div class="g-post__footer">
        <form
            action="<?= $hasLiked ? 'unlikePost.php' : 'likePost.php' ?>"
            method="POST"
        >
            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
            >

            <input
                type="hidden"
                name="post_id"
                value="<?= (int) $post['id'] ?>"
            >

            <button type="submit" class="g-like<?= $hasLiked ? ' is-liked' : '' ?>">
                <span class="g-ico <?= $hasLiked ? 'g-ico--like-filled' : 'g-ico--like' ?>" aria-hidden="true"></span>
                <?= $hasLiked ? 'Unlike' : 'Like' ?>
                · <?= $likeCount ?>
            </button>
            <input
                type="hidden"
                name="return_to"
                value="post"
            >
        </form>

        <span class="g-meta-link">
            <span class="g-ico g-ico--comment" aria-hidden="true"></span>
            <?= $commentCount ?> <?= $commentCount === 1 ? 'comment' : 'comments' ?>
        </span>

        <?php
        $postOwnerId = (int) $post['user_id'];
        $deletePostAction = 'deletePost.php';

        include __DIR__ . '/../includes/components/deletePostButton.php';
        ?>
    </div>

</article>

<h2 class="g-comments-title g-section-title">
    Comments <span class="g-count">(<?= $commentCount ?>)</span>
</h2>

<form class="g-comment-form" action="createComment.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <input
        type="hidden"
        name="post_id"
        value="<?= (int) $postId ?>"
    >

    <input
        type="hidden"
        name="return_to"
        value="post"
    >

    <label class="g-visually-hidden" for="comment-content">Write a comment</label>
    <textarea
        id="comment-content"
        name="content"
        placeholder="Write a comment..."
        maxlength="1000"
        required
    ></textarea>

    <button type="submit">Post Comment</button>

</form>

<?php if (empty($comments)): ?>

    <div class="g-card g-card--soft g-empty g-empty--comments">
        <p>No comments yet. Be the first to comment!</p>
    </div>

<?php else: ?>

    <div class="g-comments">
    <?php foreach ($comments as $singleComment): ?>

        <div class="comment">

            <div class="g-comment__head">
                <?= growumAvatar($singleComment['profilePicture'] ?? null, $singleComment['username'], '../', 'sm') ?>
                <a class="g-comment__name" href="../userProfile/profile.php?id=<?= (int) $singleComment['user_id'] ?>">
                    <?= htmlspecialchars(
                        $singleComment['username'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </a>
                <small class="g-comment__time"><?= htmlspecialchars(growumFormatDate($singleComment['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
            </div>

            <p>
                <?= nl2br(htmlspecialchars(
                    $singleComment['content'],
                    ENT_QUOTES,
                    'UTF-8'
                )) ?>
            </p>

            <div class="g-comment__tools">
            <?php if (
                (int) $singleComment['user_id'] === $loggedInUserId
            ): ?>

<form action="deleteComment.php" method="POST"
onsubmit="return confirm('Are you sure you want to delete this comment and all its replies?');">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <input
                        type="hidden"
                        name="comment_id"
                        value="<?= (int) $singleComment['id'] ?>"
                    >

                    <input
                        type="hidden"
                        name="post_id"
                        value="<?= (int) $postId ?>"
                    >

                    <input
                        type="hidden"
                        name="return_to"
                        value="post"
                    >

                    <button type="submit" class="g-btn--danger-quiet">
                        Delete Comment
                    </button>

                </form>

                <?php endif; ?>

                <?php
                $replyAction = 'createComment.php';
                $deleteCommentAction = 'deleteComment.php';
                $returnTo = 'post';

                include __DIR__ . '/../includes/components/replyComment.php';
                ?>
            </div>

            <?php include __DIR__ . '/../includes/components/displayReplies.php'; ?>

</div>

<?php endforeach; ?>
    </div>

<?php endif; ?>

<div class="g-actions">
    <a class="g-btn g-btn--ghost" href="../userProfile/profile.php?id=<?= (int) $post['user_id'] ?>">
        <span class="g-ico g-ico--profile" aria-hidden="true"></span>
        Back to profile
    </a>
    <a class="g-btn g-btn--ghost" href="../home.php">
        <span class="g-ico g-ico--home" aria-hidden="true"></span>
        Back to feed
    </a>
</div>

</main>

<?php include __DIR__ . '/../includes/components/siteFooter.php'; ?>

</body>

</html>

