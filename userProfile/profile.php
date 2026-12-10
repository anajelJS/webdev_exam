<?php
session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';

$auth = new Auth();
$auth->requireLogin($pdo);

$loggedInUserId = (int) $_SESSION['user_id'];

$profileUserId = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);

if (isset($_GET['id']) && $profileUserId === false) {
    http_response_code(400);
    exit("Invalid profile ID.");
}

if ($profileUserId === null) {
    $profileUserId = $loggedInUserId;
}

$isOwnProfile = ($profileUserId === $loggedInUserId);

$query = $pdo->prepare(
    "SELECT
        userAccount.username,
        userAccount.fName,
        userAccount.lName,
        userAccount.bio,
        userAccount.profilePicture,
        userPostStatsView.total_posts,
        userPostStatsView.total_likes_received
     FROM userAccount
     LEFT JOIN userPostStatsView
        ON userAccount.id = userPostStatsView.user_id
     WHERE userAccount.id = ?"
);
$query->execute([$profileUserId]);
$user = $query->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    http_response_code(404);
    exit("User not found.");
}
$postsQuery = $pdo->prepare(
    "SELECT
        post.id,
        post.content,
        post.image,
        post.createdAt
     FROM post
     WHERE post.user_id = ?
     ORDER BY post.createdAt DESC, post.id DESC"
);

$postsQuery->execute([$profileUserId]);

$profilePosts = $postsQuery->fetchAll(PDO::FETCH_ASSOC);

require_once __DIR__ . '/../includes/theme.php';
require_once __DIR__ . '/../includes/components/viewHelpers.php';

$growumBase = '../';
$growumNav = $isOwnProfile ? 'profile' : '';
$profileStatus = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="g-body g-has-tabbar">

<?php include __DIR__ . '/../includes/components/siteHeader.php'; ?>

<main id="main" class="g-main">

<?php if ($isOwnProfile && $profileStatus === 'pictureUpdated'): ?>
    <p class="g-notice g-notice--success">Your profile picture has been updated.</p>
<?php elseif ($isOwnProfile && $profileStatus === 'updated'): ?>
    <p class="g-notice g-notice--success">Your bio has been saved.</p>
<?php endif; ?>

<section class="g-profile" aria-labelledby="profile-handle">

    <div class="g-profile__banner" aria-hidden="true"></div>

    <div class="g-profile__avatar">
        <?= growumAvatar($user['profilePicture'] ?? null, $user['username'], '../', 'xl', 'Profile picture') ?>
    </div>

    <h1 class="g-profile__handle" id="profile-handle">
        @<?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
    </h1>

    <p class="g-profile__name">
        <?= htmlspecialchars($user['fName'] . ' ' . $user['lName'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <?php if (!empty($user['bio'])): ?>
        <p class="g-profile__bio"><?= htmlspecialchars($user['bio'], ENT_QUOTES, 'UTF-8') ?></p>
    <?php else: ?>
        <p class="g-profile__bio g-profile__bio--empty">No bio yet.</p>
    <?php endif; ?>

    <div class="g-stats profile-stats">
        <div>
            <strong><?= (int) ($user['total_posts'] ?? 0) ?></strong>
            <span>Posts</span>
        </div>
        <div>
            <strong><?= (int) ($user['total_likes_received'] ?? 0) ?></strong>
            <span>Likes received</span>
        </div>
    </div>

</section>

<?php if ($isOwnProfile): ?>

<ul class="g-menu" aria-label="Your account">
    <li>
        <a class="g-menu__item" href="editProfile.php">
            <span class="g-ico g-ico--edit" aria-hidden="true"></span>
            Edit profile
        </a>
    </li>
    <li>
        <a class="g-menu__item" href="../settings/settings.php">
            <span class="g-ico g-ico--settings" aria-hidden="true"></span>
            Account settings
        </a>
    </li>
    <li>
        <a class="g-menu__item" href="../home.php?page=about">
            <span class="g-ico g-ico--about" aria-hidden="true"></span>
            About
        </a>
    </li>
    <li>
        <a class="g-menu__item g-menu__item--danger" href="../logout.php">
            <span class="g-ico g-ico--logout" aria-hidden="true"></span>
            Logout
        </a>
    </li>
</ul>

<?php else: ?>

<div class="g-actions">
    <a class="g-btn g-btn--ghost" href="../home.php">
        <span class="g-ico g-ico--back" aria-hidden="true"></span>
        Back to feed
    </a>
</div>

<?php endif; ?>

<h2 class="g-section-title">Posts</h2>

<?php if (empty($profilePosts)): ?>

    <div class="g-card g-empty"><p>No posts yet.</p></div>

<?php else: ?>

    <div class="g-grid">
        <?php foreach ($profilePosts as $post): ?>

            <?php if (!empty($post['image'])): ?>

                <a class="g-grid__tile" href="../posts/viewPost.php?id=<?= (int) $post['id'] ?>">
                    <img
                        src="../uploads/posts/<?= htmlspecialchars($post['image'], ENT_QUOTES, 'UTF-8') ?>"
                        alt="Post image"
                        loading="lazy"
                    >
                </a>

            <?php else: ?>

                <a class="g-grid__tile g-grid__tile--text" href="../posts/viewPost.php?id=<?= (int) $post['id'] ?>">
                    <p>
                        <?= htmlspecialchars($post['content'], ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </a>

            <?php endif; ?>

        <?php endforeach; ?>
    </div>

<?php endif; ?>

</main>

<?php include __DIR__ . '/../includes/components/siteFooter.php'; ?>

</body>

</html>