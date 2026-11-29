<?php
$replies = $comment->getReplies(
    (int) $singleComment['id']
);
?>

<?php foreach ($replies as $reply): ?>

    <div class="comment-reply"
        style="margin-left: 30px; padding-left: 10px; border-left: 2px solid #ccc;">

        <strong>
            <?= htmlspecialchars($reply['username'], ENT_QUOTES, 'UTF-8') ?>
        </strong>

        <p>
            <?= nl2br(htmlspecialchars($reply['content'], ENT_QUOTES, 'UTF-8')) ?>
        </p>

        <?php if ((int) $reply['user_id'] === $loggedInUserId): ?>

            <form
                action="<?= htmlspecialchars($deleteCommentAction, ENT_QUOTES, 'UTF-8') ?>"
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this reply?');">

                <input type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                <input type="hidden"
                    name="comment_id"
                    value="<?= (int) $reply['id'] ?>">

                <input type="hidden"
                    name="post_id"
                    value="<?= (int) $postId ?>">

                <input type="hidden"
                    name="return_to"
                    value="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit">Delete Reply</button>

            </form>

        <?php endif; ?>

    </div>

<?php endforeach; ?>
