<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$query = $pdo->prepare(
    "SELECT
        post.id,
        post.user_id,
        post.content,
        post.image,
        post.isSticky,
        post.createdAt,
        userAccount.username
     FROM post
     INNER JOIN userAccount
         ON post.user_id = userAccount.id
     ORDER BY post.createdAt DESC, post.id DESC"
);

$query->execute();

$posts = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="g-section-title">Manage Posts</h2>

<div class="g-table-wrap">
<table class="g-table">
    <tr>
        <th>ID</th>
        <th>Author</th>
        <th>Image</th>
        <th>Content</th>
        <th>Created</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($posts as $post): ?>
        <tr>
            <td data-label="ID">
                <?= (int) $post['id'] ?>
                <?php if ((int) $post['isSticky'] === 1): ?>
                    <br><span class="g-badge"><span class="g-ico g-ico--pin" aria-hidden="true"></span>Pinned</span>
                <?php endif; ?>
            </td>

            <td data-label="Author">
                <a href="../userProfile/profile.php?id=<?= (int) $post['user_id'] ?>">
                    <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </td>

            <td data-label="Image">
                <?php if (!empty($post['image'])): ?>
                    <img
                        class="g-thumb"
                        src="../uploads/posts/<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Post image"
                        loading="lazy"
                    >
                <?php else: ?>
                    <span class="g-pill">No image</span>
                <?php endif; ?>
            </td>

            <td data-label="Content" class="g-table__content">
                <?= htmlspecialchars($post['content'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Created">
                <?= htmlspecialchars($post['createdAt'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Actions">
                <div class="g-table__actions">
                <a class="g-btn g-btn--ghost g-btn--small" href="../posts/viewPost.php?id=<?= (int) $post['id'] ?>">
                    View Post
                </a>
                <a class="g-btn g-btn--ghost g-btn--small" href="index.php?page=editPost&id=<?= (int) $post['id'] ?>#editPostForm">
                    <span class="g-ico g-ico--edit" aria-hidden="true"></span>
                    Edit Post
                </a>
                <form action="deletePost.php" method="POST"
                    onsubmit="return confirm('Are you sure you want to permanently delete this post?');">

                    <input type="hidden" name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                    <input type="hidden" name="post_id"
                        value="<?= (int) $post['id'] ?>">

                    <button type="submit" class="g-btn--danger g-btn--small">
                        <span class="g-ico g-ico--delete" aria-hidden="true"></span>
                        Delete Post
                    </button>

                </form>

                <?php if (trim((string) ($post['image'] ?? '')) !== ''): ?>
                    <form action="updateStickyPost.php" method="POST">
                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="post_id"
                            value="<?= (int) $post['id'] ?>">

                        <?php if ((int) $post['isSticky'] === 1): ?>
                            <input type="hidden" name="sticky_action" value="unpin">
                            <button type="submit" class="g-btn--ghost g-btn--small">
                                <span class="g-ico g-ico--pin" aria-hidden="true"></span>
                                Unpin
                            </button>
                        <?php else: ?>
                            <input type="hidden" name="sticky_action" value="pin">
                            <button type="submit" class="g-btn--small">
                                <span class="g-ico g-ico--pin" aria-hidden="true"></span>
                                Pin
                            </button>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
                </div>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>
