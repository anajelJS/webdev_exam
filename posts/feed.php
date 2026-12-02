
<?php
$allowedHomeSections = ['feed', 'pinned', 'hot', 'activity'];
$homeSection = $_GET['section'] ?? 'feed';

if (!is_string($homeSection) || !in_array($homeSection, $allowedHomeSections, true)) {
    $homeSection = 'feed';
}
?>

<link rel="stylesheet" href="css/style.css">

<nav class="home-tablist" aria-label="Homepage sections">
    <a class="home-tab<?= $homeSection === 'feed' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=feed"<?php if ($homeSection === 'feed'): ?> aria-current="page"<?php endif; ?>>Feed</a>
    <a class="home-tab<?= $homeSection === 'pinned' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=pinned"<?php if ($homeSection === 'pinned'): ?> aria-current="page"<?php endif; ?>>Pinned</a>
    <a class="home-tab<?= $homeSection === 'hot' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=hot"<?php if ($homeSection === 'hot'): ?> aria-current="page"<?php endif; ?>>Hot</a>
    <a class="home-tab<?= $homeSection === 'activity' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=activity"<?php if ($homeSection === 'activity'): ?> aria-current="page"<?php endif; ?>>Activity</a>
</nav>

<?php if ($homeSection === 'pinned'): ?>

<h2>Sticky posts</h2>

<?php
$stickyPosts = [];

foreach ($posts as $stickyPost) {
    if ((int) ($stickyPost['isSticky'] ?? 0) !== 1 || empty($stickyPost['image'])) {
        continue;
    }

    $stickyPosts[] = $stickyPost;

    if (count($stickyPosts) === 3) {
        break;
    }
}
?>

<?php if (empty($stickyPosts)): ?>

    <p>No sticky posts yet.</p>

<?php else: ?>

    <?php foreach ($stickyPosts as $stickyPost): ?>

        <p>
            <img
                src="uploads/posts/<?= htmlspecialchars($stickyPost['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Sticky post image"
                width="200"
            >
            <br>
            <strong>
                <?= htmlspecialchars($stickyPost['username'], ENT_QUOTES, 'UTF-8') ?>
            </strong>
            <br>
            <a href="posts/viewPost.php?id=<?= (int) $stickyPost['id'] ?>">
                View post
            </a>
        </p>

    <?php endforeach; ?>

<?php endif; ?>

<h2>Latest comments on sticky posts</h2>

<p>These are the five newest comments and replies on the featured sticky posts.</p>

<?php $stickyComments = $comment->getLatestStickyComments(5); ?>

<?php if (empty($stickyComments)): ?>

    <p>No comments on sticky posts yet.</p>

<?php else: ?>

    <?php foreach ($stickyComments as $stickyComment): ?>

        <?php
            $stickyPreview = $stickyComment['content'];

            if (mb_strlen($stickyPreview, 'UTF-8') > 80) {
                $stickyPreview = mb_substr($stickyPreview, 0, 80, 'UTF-8') . '...';
            }
        ?>

        <p>
            <strong><?= htmlspecialchars($stickyComment['username'], ENT_QUOTES, 'UTF-8') ?></strong>
            — <?= htmlspecialchars($stickyPreview, ENT_QUOTES, 'UTF-8') ?>
            <small><?= htmlspecialchars($stickyComment['createdAt'], ENT_QUOTES, 'UTF-8') ?></small>
            <a href="posts/viewPost.php?id=<?= (int) $stickyComment['post_id'] ?>">View post</a>
        </p>

    <?php endforeach; ?>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'activity'): ?>

<h2>Latest comments on Growum</h2>

<p>These are the five newest comments and replies from every post.</p>

<?php $latestComments = $comment->getLatestComments(5); ?>

<?php if (empty($latestComments)): ?>

    <p>No comments yet.</p>

<?php else: ?>

    <?php foreach ($latestComments as $latestComment): ?>

        <?php
            $preview = $latestComment['content'];

            if (mb_strlen($preview, 'UTF-8') > 80) {
                $preview = mb_substr($preview, 0, 80, 'UTF-8') . '...';
            }
        ?>

        <p>
            <strong><?= htmlspecialchars($latestComment['username'], ENT_QUOTES, 'UTF-8') ?></strong>
            — <?= htmlspecialchars($preview, ENT_QUOTES, 'UTF-8') ?>
            <small><?= htmlspecialchars($latestComment['createdAt'], ENT_QUOTES, 'UTF-8') ?></small>
            <a href="posts/viewPost.php?id=<?= (int) $latestComment['post_id'] ?>">View post</a>
        </p>

    <?php endforeach; ?>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'hot'): ?>

<h2>Hot Pictures</h2>

<p>These are image posts ranked by likes from the last 7 days.</p>

<?php $hotPictures = $like->getHotPictures(3); ?>

<?php if (empty($hotPictures)): ?>

    <p>No pictures yet.</p>

<?php else: ?>

    <?php foreach ($hotPictures as $hotPicture): ?>

        <p>
            <img
                src="uploads/posts/<?= htmlspecialchars($hotPicture['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Hot picture"
                width="200"
            >
            <br>
            <strong>
                <?= htmlspecialchars($hotPicture['username'], ENT_QUOTES, 'UTF-8') ?>
            </strong>
            <br>
            <?= (int) $hotPicture['recent_like_count'] ?> likes in the last 7 days
            <br>
            <a href="posts/viewPost.php?id=<?= (int) $hotPicture['id'] ?>">
                View post
            </a>
        </p>

    <?php endforeach; ?>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'feed'): ?>

<h2>Latest Posts 🌱</h2>

<?php if (empty($posts)): ?>

    <p>No posts yet. Be the first to share something!</p>

<?php else: ?>

    <?php foreach ($posts as $post): ?>

                <div
            id="post-<?= (int) $post['id'] ?>"
            style="padding: 15px; border: 1px solid #ccc; margin-bottom: 15px;"
        >

                    <a href="userProfile/profile.php?id=<?= (int) $post['user_id'] ?>">

            <?php if (!empty($post['profilePicture'])): ?>

                <img
                    src="uploads/<?= htmlspecialchars($post['profilePicture'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="Author's profile picture"
                    width="45"
                    height="45"
                    style="object-fit: cover; border-radius: 50%;"
                >

            <?php endif; ?>

            <strong>
                <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>
            </strong>

            </a>

            <br>

            <small>
                <?= htmlspecialchars($post['createdAt'], ENT_QUOTES, 'UTF-8') ?>
            </small>

            <p style="white-space: pre-wrap;">
                <?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <?php if (!empty($post['image'])): ?>

                <img
                    src="uploads/posts/<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                    alt="Post image"
                    style="max-width: 100%; margin-top: 10px;"
                >
                
            <?php endif; ?>
            <?php
                $hasLiked = $like->hasLiked(
                    (int) $_SESSION['user_id'],
                    (int) $post['id']
                );

                $likeCount = (int) ($post['like_count'] ?? 0);
                $commentCount = (int) ($post['comment_count'] ?? 0);
            ?>

            <form
                action="<?= $hasLiked ? 'posts/unlikePost.php' : 'posts/likePost.php' ?>"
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

                <button type="submit">
                    <?= $hasLiked ? '💔 Unlike' : '❤️ Like' ?>
                    (<?= $likeCount ?>)
                </button>
            </form>
            <p>
                💬 <?= $commentCount ?> comments
            </p>
            <form action="posts/createComment.php" method="POST">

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

                <textarea
                    name="content"
                    placeholder="Write a comment..."
                    maxlength="1000"
                    required
                ></textarea>

                <button type="submit">Post Comment</button>

            </form>
            <?php
            $postId = (int) $post['id'];
            $loggedInUserId = (int) $_SESSION['user_id'];

            $comments = $comment->getComments($postId);

            $replyAction = 'posts/createComment.php';
            $deleteCommentAction = 'posts/deleteComment.php';
            $returnTo = 'feed';
            ?>

            <div class="comments">

                <?php foreach ($comments as $singleComment): ?>

                    <div class="comment">

                        <strong>
                            <?= htmlspecialchars($singleComment['username'], ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        <p>
                            <?= nl2br(htmlspecialchars($singleComment['content'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>
                        <?php if ((int) $singleComment['user_id'] === (int) $_SESSION['user_id']): ?>

                            <form action="posts/deleteComment.php" method="POST"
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
                                value="<?= (int) $post['id'] ?>"
                             >

                            <button type="submit">Delete Comment</button>

                            </form>

                    <?php endif; ?>

                    <?php
                    include __DIR__ . '/../includes/components/replyComment.php';
                    include __DIR__ . '/../includes/components/displayReplies.php';
                    ?>

                    </div>

                    <?php endforeach; ?>

                </div>

                <?php
                    $postId = (int) $post['id'];
                    $postOwnerId = (int) $post['user_id'];
                    $loggedInUserId = (int) $_SESSION['user_id'];

                    $deletePostAction = 'posts/deletePost.php';

                    include __DIR__ . '/../includes/components/deletePostButton.php';
                ?>

                </div>

                <?php endforeach; ?>

                <?php endif; ?>

<?php endif; ?>

 