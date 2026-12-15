
<?php
$allowedHomeSections = ['feed', 'pinned', 'hot', 'activity'];
$homeSection = $_GET['section'] ?? 'feed';

if (!is_string($homeSection) || !in_array($homeSection, $allowedHomeSections, true)) {
    $homeSection = 'feed';
}

require_once __DIR__ . '/../includes/components/viewHelpers.php';
?>

<nav class="home-tablist" aria-label="Homepage sections">
    <a class="home-tab<?= $homeSection === 'feed' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=feed"<?php if ($homeSection === 'feed'): ?> aria-current="page"<?php endif; ?>><span class="g-ico g-ico--feed" aria-hidden="true"></span>Feed</a>
    <a class="home-tab<?= $homeSection === 'pinned' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=pinned"<?php if ($homeSection === 'pinned'): ?> aria-current="page"<?php endif; ?>><span class="g-ico g-ico--pin" aria-hidden="true"></span>Pinned</a>
    <a class="home-tab<?= $homeSection === 'hot' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=hot"<?php if ($homeSection === 'hot'): ?> aria-current="page"<?php endif; ?>><span class="g-ico g-ico--flame" aria-hidden="true"></span>Hot</a>
    <a class="home-tab<?= $homeSection === 'activity' ? ' is-active' : '' ?>" href="home.php?page=feed&amp;section=activity"<?php if ($homeSection === 'activity'): ?> aria-current="page"<?php endif; ?>><span class="g-ico g-ico--comment" aria-hidden="true"></span>Activity</a>
</nav>

<?php if ($homeSection === 'pinned'): ?>

<h2 class="g-section-title">Sticky posts</h2>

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

    <div class="g-card g-empty"><p>No sticky posts yet.</p></div>

<?php else: ?>

    <div class="g-pinned-list">
    <?php foreach ($stickyPosts as $stickyPost): ?>

        <a class="g-feature" href="posts/viewPost.php?id=<?= (int) $stickyPost['id'] ?>">
            <img
                src="uploads/posts/<?= htmlspecialchars($stickyPost['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Sticky post image by <?= htmlspecialchars($stickyPost['username'], ENT_QUOTES, 'UTF-8') ?>"
                loading="lazy"
            >
            <span class="g-feature__body">
                <?= growumAvatar($stickyPost['profilePicture'] ?? null, $stickyPost['username'], '', 'sm') ?>
                <span class="g-feature__name"><?= htmlspecialchars($stickyPost['username'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="g-badge"><span class="g-ico g-ico--pin" aria-hidden="true"></span>Pinned</span>
                <span class="g-feature__cta">View post</span>
            </span>
        </a>

    <?php endforeach; ?>
    </div>

<?php endif; ?>

<h2 class="g-section-title">Latest comments on sticky posts</h2>

<p class="g-lede">These are the five newest comments and replies on the featured sticky posts.</p>

<?php $stickyComments = $comment->getLatestStickyComments(5); ?>

<?php if (empty($stickyComments)): ?>

    <div class="g-card g-empty g-empty--comments"><p>No comments on sticky posts yet.</p></div>

<?php else: ?>

    <ul class="g-activity">
    <?php foreach ($stickyComments as $stickyComment): ?>

        <?php
            $stickyPreview = $stickyComment['content'];

            if (mb_strlen($stickyPreview, 'UTF-8') > 80) {
                $stickyPreview = mb_substr($stickyPreview, 0, 80, 'UTF-8') . '...';
            }
        ?>

        <li class="g-activity__item">
            <div class="g-activity__top">
                <a class="g-comment__name" href="userProfile/profile.php?id=<?= (int) $stickyComment['user_id'] ?>"><?= htmlspecialchars($stickyComment['username'], ENT_QUOTES, 'UTF-8') ?></a>
                <small class="g-comment__time"><?= htmlspecialchars(growumFormatDate($stickyComment['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
            </div>
            <p class="g-activity__quote">“<?= htmlspecialchars($stickyPreview, ENT_QUOTES, 'UTF-8') ?>”</p>
            <a class="g-activity__link" href="posts/viewPost.php?id=<?= (int) $stickyComment['post_id'] ?>">View post</a>
        </li>

    <?php endforeach; ?>
    </ul>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'activity'): ?>

<h2 class="g-section-title">Latest comments on Growum</h2>

<p class="g-lede">These are the five newest comments and replies from every post.</p>

<?php $latestComments = $comment->getLatestComments(5); ?>

<?php if (empty($latestComments)): ?>

    <div class="g-card g-empty g-empty--comments"><p>No comments yet.</p></div>

<?php else: ?>

    <ul class="g-activity">
    <?php foreach ($latestComments as $latestComment): ?>

        <?php
            $preview = $latestComment['content'];

            if (mb_strlen($preview, 'UTF-8') > 80) {
                $preview = mb_substr($preview, 0, 80, 'UTF-8') . '...';
            }
        ?>

        <li class="g-activity__item">
            <div class="g-activity__top">
                <a class="g-comment__name" href="userProfile/profile.php?id=<?= (int) $latestComment['user_id'] ?>"><?= htmlspecialchars($latestComment['username'], ENT_QUOTES, 'UTF-8') ?></a>
                <small class="g-comment__time"><?= htmlspecialchars(growumFormatDate($latestComment['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
            </div>
            <p class="g-activity__quote">“<?= htmlspecialchars($preview, ENT_QUOTES, 'UTF-8') ?>”</p>
            <a class="g-activity__link" href="posts/viewPost.php?id=<?= (int) $latestComment['post_id'] ?>">View post</a>
        </li>

    <?php endforeach; ?>
    </ul>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'hot'): ?>

<h2 class="g-section-title">Hot Pictures</h2>

<p class="g-lede">These are image posts ranked by likes from the last 7 days.</p>

<?php $hotPictures = $like->getHotPictures(3); ?>

<?php if (empty($hotPictures)): ?>

    <div class="g-card g-empty"><p>No pictures yet.</p></div>

<?php else: ?>

    <div class="g-hot-grid">
    <?php foreach ($hotPictures as $hotRank => $hotPicture): ?>

        <a class="g-feature" href="posts/viewPost.php?id=<?= (int) $hotPicture['id'] ?>">
            <img
                src="uploads/posts/<?= htmlspecialchars($hotPicture['image'], ENT_QUOTES, 'UTF-8') ?>"
                alt="Hot picture by <?= htmlspecialchars($hotPicture['username'], ENT_QUOTES, 'UTF-8') ?>"
                loading="lazy"
            >
            <span class="g-feature__body">
                <span class="g-hot-rank" aria-label="Rank <?= $hotRank + 1 ?>"><?= $hotRank + 1 ?></span>
                <span class="g-feature__name"><?= htmlspecialchars($hotPicture['username'], ENT_QUOTES, 'UTF-8') ?></span>
                <span class="g-badge">
                    <span class="g-ico g-ico--like-filled" aria-hidden="true"></span>
                    <?= (int) $hotPicture['recent_like_count'] ?> likes in the last 7 days
                </span>
            </span>
        </a>

    <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php endif; ?>

<?php if ($homeSection === 'feed'): ?>

<a class="g-compose-link" href="home.php?page=createPost">
    <span class="g-compose-link__plus"><span class="g-ico g-ico--create" aria-hidden="true"></span></span>
    <span>Share something with the community…</span>
</a>

<h2 class="g-section-title">Latest Posts</h2>

<?php if (empty($posts)): ?>

    <div class="g-card g-empty"><p>No posts yet. Be the first to share something!</p></div>

<?php else: ?>

    <div class="g-feed">
    <?php foreach ($posts as $post): ?>

        <article
            id="post-<?= (int) $post['id'] ?>"
            class="g-post<?= (int) ($post['isSticky'] ?? 0) === 1 ? ' g-post--sticky' : '' ?>"
        >

            <header class="g-post__header">
                <a class="g-post__author" href="userProfile/profile.php?id=<?= (int) $post['user_id'] ?>">
                    <?= growumAvatar($post['profilePicture'] ?? null, $post['username'], '') ?>
                    <span>
                        <span class="g-post__name"><?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?></span>
                        <small class="g-post__time"><?= htmlspecialchars(growumFormatDate($post['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
                    </span>
                </a>
                <?php if ((int) ($post['isSticky'] ?? 0) === 1): ?>
                    <span class="g-badge"><span class="g-ico g-ico--pin" aria-hidden="true"></span>Pinned</span>
                <?php endif; ?>
            </header>

            <?php if (trim((string) $post['content']) !== ''): ?>
                <p class="g-post__text"><?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <?php if (!empty($post['image'])): ?>
                <a class="g-post__media" href="posts/viewPost.php?id=<?= (int) $post['id'] ?>">
                    <img
                        src="uploads/posts/<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Post image by <?= htmlspecialchars($post['username'], ENT_QUOTES, 'UTF-8') ?>"
                        loading="lazy"
                    >
                </a>
            <?php endif; ?>

            <?php
                $hasLiked = $like->hasLiked(
                    (int) $_SESSION['user_id'],
                    (int) $post['id']
                );

                $likeCount = (int) ($post['like_count'] ?? 0);
                $commentCount = (int) ($post['comment_count'] ?? 0);
            ?>

            <div class="g-post__footer">
                <form
                    class="g-like-form"
                    action="<?= $hasLiked ? 'posts/unlikePost.php' : 'posts/likePost.php' ?>"
                    method="POST"
                    data-liked="<?= $hasLiked ? '1' : '0' ?>"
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

                    <button
                        type="submit"
                        class="g-like<?= $hasLiked ? ' is-liked' : '' ?>"
                        aria-pressed="<?= $hasLiked ? 'true' : 'false' ?>"
                    >
                        <span class="g-ico <?= $hasLiked ? 'g-ico--like-filled' : 'g-ico--like' ?>" aria-hidden="true"></span>
                        <span class="g-visually-hidden g-like__action"><?= $hasLiked ? 'Unlike' : 'Like' ?></span>
                        <span class="g-like__count"><?= $likeCount ?></span>
                        <span class="g-visually-hidden">likes</span>
                    </button>
                </form>

                <a class="g-meta-link g-thread-toggle--open" href="#post-<?= (int) $post['id'] ?>">
                    <span class="g-ico g-ico--comment" aria-hidden="true"></span>
                    <?= $commentCount ?> <?= $commentCount === 1 ? 'comment' : 'comments' ?>
                </a>
                <a class="g-meta-link g-thread-toggle--close" href="#feed-closed">
                    <span class="g-ico g-ico--close" aria-hidden="true"></span>
                    Hide comments
                </a>

                <a class="g-meta-link" href="posts/viewPost.php?id=<?= (int) $post['id'] ?>">Open</a>

                <?php
                    $postId = (int) $post['id'];
                    $postOwnerId = (int) $post['user_id'];
                    $loggedInUserId = (int) $_SESSION['user_id'];

                    $deletePostAction = 'posts/deletePost.php';

                    include __DIR__ . '/../includes/components/deletePostButton.php';
                ?>
            </div>

            <div class="g-thread">
                <form class="g-comment-form" action="posts/createComment.php" method="POST">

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

                    <label class="g-visually-hidden" for="comment-<?= (int) $post['id'] ?>">Write a comment</label>
                    <textarea
                        id="comment-<?= (int) $post['id'] ?>"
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

                            <div class="g-comment__head">
                                <?= growumAvatar($singleComment['profilePicture'] ?? null, $singleComment['username'], '', 'sm') ?>
                                <a class="g-comment__name" href="userProfile/profile.php?id=<?= (int) $singleComment['user_id'] ?>">
                                    <?= htmlspecialchars($singleComment['username'], ENT_QUOTES, 'UTF-8') ?>
                                </a>
                                <small class="g-comment__time"><?= htmlspecialchars(growumFormatDate($singleComment['createdAt']), ENT_QUOTES, 'UTF-8') ?></small>
                            </div>

                            <p>
                                <?= nl2br(htmlspecialchars($singleComment['content'], ENT_QUOTES, 'UTF-8')) ?>
                            </p>

                            <div class="g-comment__tools">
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

                                <button type="submit" class="g-btn--danger-quiet">Delete Comment</button>

                                </form>

                            <?php endif; ?>

                            <?php include __DIR__ . '/../includes/components/replyComment.php'; ?>
                            </div>

                            <?php include __DIR__ . '/../includes/components/displayReplies.php'; ?>

                        </div>

                    <?php endforeach; ?>

                </div>
            </div>

        </article>

    <?php endforeach; ?>
    </div>

<?php endif; ?>

<?php endif; ?>
