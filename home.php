<?php
session_start();
require_once "includes/connection.php";
require_once "classes/like.php";
require_once "classes/comment.php";
require_once "classes/auth.php";

$auth = new Auth();

$auth->requireLogin($pdo, 'login.php');
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$roleQuery = $pdo->prepare(
    "SELECT role.name
     FROM userAccount
     INNER JOIN role
         ON userAccount.role_id = role.id
     WHERE userAccount.id = ?"
);

$roleQuery->execute([(int) $_SESSION['user_id']]);

$isAdmin = ($roleQuery->fetchColumn() === 'admin');

$like = new Like($pdo);
$comment = new Comment($pdo);
$user_id =  $_SESSION['user_id'];

$query = $pdo->prepare(
    "SELECT username, profilePicture FROM userAccount WHERE id = ?"
);

$query->execute([$user_id]);

$user = $query->fetch(PDO::FETCH_ASSOC);

if ($user && is_string($user['username'])) {
    $_SESSION['username'] = $user['username'];
}

$postsQuery = $pdo->prepare(
    "SELECT post.id, post.user_id, post.content, post.image, post.isSticky, post.createdAt,
            userAccount.username, userAccount.profilePicture,
            postEngagementView.like_count,
            postEngagementView.comment_count
     FROM post
     INNER JOIN userAccount
         ON post.user_id = userAccount.id
     LEFT JOIN postEngagementView
         ON post.id = postEngagementView.post_id
     ORDER BY post.createdAt DESC, post.id DESC"
);

$postsQuery->execute();

$posts = $postsQuery->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/theme.php';
require_once 'includes/components/viewHelpers.php';

$page = $_GET['page'] ?? 'feed';

$growumBase = '';
$growumNav = match ($page) {
    'createPost' => 'create',
    'about' => 'about',
    default => 'feed',
};
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body class="g-body g-has-tabbar">

<?php include 'includes/components/siteHeader.php'; ?>

<main id="main" class="g-main">

<?php if ($page === 'feed'): ?>
    <section class="g-welcome" aria-label="Welcome">
        <a href="userProfile/profile.php" aria-label="Your profile">
            <?= growumAvatar($user['profilePicture'] ?? null, $_SESSION['username'], '', 'lg') ?>
        </a>
        <div>
            <h1>Welcome back, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p>What would you like to do today?</p>
        </div>
        <div class="g-actions">
            <a class="g-btn" href="home.php?page=createPost">
                <span class="g-ico g-ico--edit" aria-hidden="true"></span>
                Create post
            </a>
        </div>
    </section>
<?php endif; ?>

<?php
switch ($page) {
    case 'createPost':
        include 'posts/createPost.php';
        break;

    case 'feed':
        include 'posts/feed.php';
        break;

    case 'about':
        require_once 'classes/platformInfo.php';
        $platform = new PlatformInfo($pdo);
        $platformInfo = $platform->get();
        include 'includes/components/aboutContent.php';
        break;

    default:
        echo '<div class="g-card g-empty"><h3>Page not found.</h3></div>';
        break;
}
?>

</main>

<div id="g-like-live" class="g-visually-hidden" aria-live="polite" aria-atomic="true"></div>

<?php include 'includes/components/siteFooter.php'; ?>

<script src="js/feed-likes.js" defer></script>

</body>

</html>
