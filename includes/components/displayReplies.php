<?php
require_once __DIR__ . '/viewHelpers.php';

$replies = $comment->getReplies(
    (int) $singleComment['id']
);
?>

<?php foreach ($replies as $reply): ?>

    <div class="comment-reply">

        <div class="g-comment__head">
            <?= growumAvatar($reply['profilePicture'] ?? null, $reply['username'], $growumBase ?? '', 'sm') ?>
            <a class="g-comment__name" href="<?= htmlspecialchars(($growumBase ?? '') . 'userProfile/profile.php?id=' . (int) $reply['user_id'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($reply['username'], ENT_QUOTES, 'UTF-8') ?>
            </a>
            <small class="g-comment__time"><?= htmlspecialchars(growumFormatDate($reply['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
        </div>
        <span class="g-reply-to">Replying to <?= htmlspecialchars($singleComment['username'], ENT_QUOTES, 'UTF-8') ?></span>

        <p>
            <?= nl2br(htmlspecialchars($reply['content'], ENT_QUOTES, 'UTF-8')) ?>
        </p>

        <?php if ((int) $reply['user_id'] === $loggedInUserId): ?>

            <div class="g-comment__tools">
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

                <button type="submit" class="g-btn--danger-quiet">Delete Reply</button>

            </form>
            </div>

        <?php endif; ?>

    </div>

<?php endforeach; ?>
