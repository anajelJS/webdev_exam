<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$postId || $postId < 1) {
    exit("Invalid post ID.");
}

$query = $pdo->prepare(
    "SELECT id, content, image
     FROM post
     WHERE id = ?"
);

$query->execute([$postId]);

$selectedPost = $query->fetch(PDO::FETCH_ASSOC);

if (!$selectedPost) {
    exit("Post not found.");
}
?>

<section class="g-card g-admin-form" id="editPostForm">

<h2>Edit Post</h2>

<?php if (!empty($selectedPost['image'])): ?>
    <img
        class="g-thumb"
        src="../uploads/posts/<?= htmlspecialchars($selectedPost['image'], ENT_QUOTES, 'UTF-8') ?>"
        alt="Post image"
        width="200"
    >
<?php endif; ?>

<form class="g-form" action="updatePost.php" method="POST">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <input type="hidden" name="post_id"
        value="<?= (int) $selectedPost['id'] ?>">

    <div class="g-field">
        <label for="content">Post content:</label>
        <textarea id="content" name="content" rows="5"><?= htmlspecialchars($selectedPost['content'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="g-actions">
        <button type="submit">Save Changes</button>
        <a class="g-btn g-btn--quiet" href="index.php?page=posts">Cancel</a>
    </div>

</form>

</section>
