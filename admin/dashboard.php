<?php
if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}
$userCount = (int) $pdo
    ->query("SELECT COUNT(*) FROM userAccount")
    ->fetchColumn();

$postCount = (int) $pdo
    ->query("SELECT COUNT(*) FROM post")
    ->fetchColumn();

$commentCount = (int) $pdo
    ->query("SELECT COUNT(*) FROM postComment")
    ->fetchColumn();
?>

<h2 class="g-section-title">Dashboard Overview</h2>

<div class="g-stat-grid">
    <div class="g-stat">
        <span class="g-ico g-ico--users" aria-hidden="true"></span>
        <strong><?= $userCount ?></strong>
        <span>Total users</span>
    </div>
    <div class="g-stat">
        <span class="g-ico g-ico--image" aria-hidden="true"></span>
        <strong><?= $postCount ?></strong>
        <span>Total posts</span>
    </div>
    <div class="g-stat">
        <span class="g-ico g-ico--comment" aria-hidden="true"></span>
        <strong><?= $commentCount ?></strong>
        <span>Total comments</span>
    </div>
</div>


<?php


if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$query = $pdo->prepare(
    "SELECT
        userAccount.id,
        userAccount.username,
        userAccount.email,
        userAccount.createdAt,
        role.name AS role
     FROM userAccount
     INNER JOIN role
         ON userAccount.role_id = role.id
     ORDER BY userAccount.createdAt DESC, userAccount.id DESC"
);

$query->execute();

$users = $query->fetchAll(PDO::FETCH_ASSOC);
?>

<h2 class="g-section-title">Manage Users</h2>

<div class="g-table-wrap">
<table class="g-table">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Registered</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($users as $user): ?>
        <tr>
            <td data-label="ID"><?= (int) $user['id'] ?></td>

            <td data-label="Username">
                <strong><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></strong>
            </td>

            <td data-label="Email" class="g-table__content">
                <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Role">
                <span class="g-pill<?= $user['role'] === 'admin' ? ' g-pill--admin' : '' ?>"><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></span>
            </td>

            <td data-label="Registered">
                <?= htmlspecialchars($user['createdAt'], ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td data-label="Actions">
                <?php if ($user['role'] === 'admin'): ?>
                    <span class="g-pill g-pill--admin">Protected</span>
                <?php else: ?>
                    <a class="g-btn g-btn--ghost g-btn--small" href="index.php?page=editUser&id=<?= (int) $user['id'] ?>">
                        <span class="g-ico g-ico--edit" aria-hidden="true"></span>
                        Edit Profile and Picture
                    </a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
</div>
