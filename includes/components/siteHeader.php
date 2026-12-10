<?php
/*
    Shared top bar + navigation.
    Set before including:
        $growumBase  '' for root pages, '../' for pages inside a folder
        $growumNav   key of the active link: feed, create, about, profile, admin, login, signup
    On phones the nav is shown as a bottom tab bar (see .g-nav in css/style.css).
*/
$growumBase = $growumBase ?? '';
$growumNav = $growumNav ?? '';
$growumLoggedIn = isset($_SESSION['user_id']);

if ($growumLoggedIn && !isset($isAdmin) && isset($pdo) && $pdo instanceof PDO) {
    $growumRoleQuery = $pdo->prepare(
        "SELECT role.name
         FROM userAccount
         INNER JOIN role
             ON userAccount.role_id = role.id
         WHERE userAccount.id = ?"
    );

    $growumRoleQuery->execute([(int) $_SESSION['user_id']]);

    $isAdmin = ($growumRoleQuery->fetchColumn() === 'admin');
}

if ($growumLoggedIn) {
    $growumLinks = [
        'feed' => ['home.php', 'Feed', 'home'],
        'create' => ['home.php?page=createPost', 'Create', 'create'],
        'about' => ['home.php?page=about', 'About', 'about'],
        'profile' => ['userProfile/profile.php', 'Profile', 'profile'],
    ];

    if (!empty($isAdmin)) {
        $growumLinks['admin'] = ['admin/index.php', 'Admin', 'admin'];
    }
} else {
    $growumLinks = [
        'about' => ['about.php', 'About', 'about'],
        'login' => ['login.php', 'Log in', 'lock'],
        'signup' => ['signup.php', 'Sign up', 'profile'],
    ];
}
?>
<a class="g-skip" href="#main">Skip to content</a>

<header class="g-topbar">
    <a class="g-brand" href="<?= htmlspecialchars($growumBase . ($growumLoggedIn ? 'home.php' : 'index.php'), ENT_QUOTES, 'UTF-8') ?>">
        <span class="g-brand__mark" aria-hidden="true"></span>
        <span>Growum</span>
    </a>

    <nav class="g-nav" aria-label="Main">
        <?php foreach ($growumLinks as $growumKey => [$growumHref, $growumLabel, $growumIcon]): ?>
            <a
                class="g-nav__link<?= $growumNav === $growumKey ? ' is-active' : '' ?>"
                href="<?= htmlspecialchars($growumBase . $growumHref, ENT_QUOTES, 'UTF-8') ?>"
                <?php if ($growumNav === $growumKey): ?>aria-current="page"<?php endif; ?>
            >
                <span class="g-ico g-ico--<?= $growumIcon ?>" aria-hidden="true"></span>
                <span><?= $growumLabel ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
