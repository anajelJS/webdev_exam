<?php
session_start();

require_once '../includes/connection.php';
require_once '../classes/auth.php';

$auth = new Auth();
$auth->requireAdmin($pdo);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
define('GROWUM_ADMIN', true);

$page = $_GET['page'] ?? 'dashboard';

require_once '../includes/theme.php';

$isAdmin = true;
$growumBase = '../';
$growumNav = 'admin';

$adminSection = match ($page) {
    'users', 'editUser', 'banUser' => 'users',
    'posts', 'editPost' => 'posts',
    'comments', 'editComment' => 'comments',
    'platform' => 'platform',
    'appearance' => 'appearance',
    default => 'dashboard',
};

$adminLinks = [
    'dashboard' => ['Overview', 'admin'],
    'users' => ['Manage Users', 'users'],
    'posts' => ['Manage Posts', 'image'],
    'comments' => ['Manage Comments', 'comment'],
    'platform' => ['Platform Info', 'about'],
    'appearance' => ['Appearance', 'settings'],
];
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="g-body g-page-admin g-has-tabbar">

<?php include __DIR__ . '/../includes/components/siteHeader.php'; ?>

<main id="main" class="g-main g-main--wide">

<div class="g-admin-head">
    <h1>Growum Admin Dashboard</h1>
    <a class="g-btn g-btn--ghost g-btn--small" href="../home.php">
        <span class="g-ico g-ico--back" aria-hidden="true"></span>
        Back to Feed
    </a>
</div>

<nav class="g-admin-nav" aria-label="Admin sections">
    <?php foreach ($adminLinks as $adminKey => [$adminLabel, $adminIcon]): ?>
        <a
            class="<?= $adminSection === $adminKey ? 'is-active' : '' ?>"
            href="index.php?page=<?= $adminKey ?>"
            <?php if ($adminSection === $adminKey): ?>aria-current="page"<?php endif; ?>
        >
            <span class="g-ico g-ico--<?= $adminIcon ?>" aria-hidden="true"></span>
            <?= $adminLabel ?>
        </a>
    <?php endforeach; ?>
</nav>

<?php
switch ($page) {
    case 'dashboard':
        include __DIR__ . '/dashboard.php';
        break;

    case 'users':
        include __DIR__ . '/users.php';
        break;
    case 'editUser':
        include __DIR__ . '/editUser.php';
        break;
    case 'posts':
        include __DIR__ . '/posts.php';
        break;
    case 'editPost':
        include __DIR__ . '/posts.php';
        include __DIR__ . '/editPost.php';
        break;
    case 'comments':
        include __DIR__ . '/comments.php';
        break;
    case 'editComment':
        include __DIR__ . '/comments.php';
        include __DIR__ . '/editComment.php';
        break;
    case 'platform':
        include __DIR__ . '/platform.php';
        break;
    case 'appearance':
        include __DIR__ . '/appearance.php';
        break;
    default:
        http_response_code(404);
        echo '<div class="g-card g-empty"><p>Page not found.</p></div>';
        break;
        case 'banUser':
            include __DIR__ . '/users.php';
            include __DIR__ . '/banUser.php';
            break;
    
        
}
?>

</main>

</body>

</html>

