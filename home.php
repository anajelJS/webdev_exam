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
    "SELECT profilePicture FROM userAccount WHERE id = ?"
);

$query->execute([$user_id]);

$user = $query->fetch(PDO::FETCH_ASSOC);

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
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<?php if (!empty($user['profilePicture'])): ?>

    <img
        src="uploads/<?= htmlspecialchars($user['profilePicture'], ENT_QUOTES, 'UTF-8') ?>"
        alt="Profile picture"
        width="100"
        height="100"
        style="object-fit: cover; border-radius: 50%;"
    >

<?php else: ?>

    <p>No profile picture yet.</p>

<?php endif; ?>

<br>

<h2>
    Welcome <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>!
    What would you like to do today?
</h2>


<a href="userProfile/profile.php">Profile</a> <br>
<a href="home.php">Feed</a> <br>
<a href="home.php?page=createPost">Create Post</a> <br>
<a href="home.php?page=about">About</a> <br>
<?php if ($isAdmin): ?>
    <a href="admin/index.php">Admin Dashboard</a> <br>
<?php endif; ?>

<?php
$page = $_GET['page'] ?? 'feed';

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
        echo "<h3>Page not found.</h3>";
        break;
}
?>

</body>

</html>
