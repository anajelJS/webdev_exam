<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$commentId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$commentId || $commentId < 1) {
    exit("Invalid comment ID.");
}

$query = $pdo->prepare(
    "SELECT id, content
     FROM postComment
     WHERE id = ?"
);

$query->execute([$commentId]);

$selectedComment = $query->fetch(PDO::FETCH_ASSOC);

if (!$selectedComment) {
    exit("Comment not found.");
}
?>

<section class="g-card g-admin-form" id="editCommentForm">

<h2>Edit Comment</h2>

<form class="g-form" action="updateComment.php" method="POST">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <input type="hidden" name="comment_id"
        value="<?= (int) $selectedComment['id'] ?>">

    <div class="g-field">
        <label for="commentContent">Comment content:</label>

        <textarea
            id="commentContent"
            name="content"
            rows="5"
            maxlength="1000"
            required
        ><?= htmlspecialchars($selectedComment['content'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="g-actions">
        <button type="submit">Save Changes</button>
        <a class="g-btn g-btn--quiet" href="index.php?page=comments">Cancel</a>
    </div>

</form>

</section>
