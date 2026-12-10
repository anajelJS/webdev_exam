<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$query = $pdo->prepare(
    "SELECT
        postComment.id,
        postComment.user_id,
        postComment.post_id,
        postComment.parent_comment_id,
        postComment.content,
        postComment.createdAt,
        userAccount.username
     FROM postComment
     INNER JOIN userAccount
         ON postComment.user_id = userAccount.id
     ORDER BY postComment.createdAt DESC, postComment.id DESC"
);

$query->execute();

$comments = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="g-section-title">Manage Comments</h2>

<div class="g-table-wrap">
<table class="g-table">
    <tr>
        <th>ID</th>
        <th>Author</th>
        <th>Comment</th>
        <th>Type</th>
        <th>Created</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($comments as $comment): ?>
        <tr>
            <td data-label="ID"><?= (int) $comment['id'] ?></td>

            <td data-label="Author">
                <a href="../userProfile/profile.php?id=<?= (int) $comment['user_id'] ?>">
                    <?= htmlspecialchars($comment['username'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </td>

            <td data-label="Comment" class="g-table__content">
                <?= htmlspecialchars($comment['content'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Type">
                <?php if ($comment['parent_comment_id'] !== null): ?>
                    <span class="g-pill">Reply</span>
                <?php else: ?>
                    <span class="g-pill g-pill--admin">Comment</span>
                <?php endif; ?>
            </td>

            <td data-label="Created">
                <?= htmlspecialchars($comment['createdAt'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Actions">
                <div class="g-table__actions">
                <a class="g-btn g-btn--ghost g-btn--small" href="../posts/viewPost.php?id=<?= (int) $comment['post_id'] ?>">
                    View Post
                </a>
                <a class="g-btn g-btn--ghost g-btn--small" href="index.php?page=editComment&id=<?= (int) $comment['id'] ?>#editCommentForm">
                    <span class="g-ico g-ico--edit" aria-hidden="true"></span>
                    Edit Comment
                </a>

                <form action="deleteComment.php" method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this comment and any of its replies?');">

                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <input type="hidden" name="comment_id"
                        value="<?= (int) $comment['id'] ?>">

                    <button type="submit" class="g-btn--danger g-btn--small">
                        <span class="g-ico g-ico--delete" aria-hidden="true"></span>
                        Delete Comment
                    </button>

                </form>
                </div>
            </td>

        </tr>
    <?php endforeach; ?>
</table>
</div>
