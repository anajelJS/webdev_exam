
<details>
    <summary>Reply</summary>

    <form action="<?= htmlspecialchars($replyAction, ENT_QUOTES, 'UTF-8') ?>"
        method="POST">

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
            name="parent_comment_id"
            value="<?= (int) $singleComment['id'] ?>"
        >

        <input
            type="hidden"
            name="return_to"
            value="<?= htmlspecialchars($returnTo, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label class="g-visually-hidden" for="reply-<?= (int) $singleComment['id'] ?>">
            Reply to <?= htmlspecialchars($singleComment['username'], ENT_QUOTES, 'UTF-8') ?>
        </label>
        <textarea
            id="reply-<?= (int) $singleComment['id'] ?>"
            name="content"
            placeholder="Write a reply..."
            maxlength="1000"
            required
        ></textarea>

        <button type="submit" class="g-btn--small">Post Reply</button>

    </form>
</details>
