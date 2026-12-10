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
        userAccount.isBanned,
        userAccount.banReason,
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
        <th>Status</th>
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

            <td data-label="Status">
                <?php if ((int) $user['isBanned'] === 1): ?>
                    <span class="g-status g-status--banned">Banned</span>
                <?php else: ?>
                    <span class="g-status g-status--active">Active</span>
                <?php endif; ?>
            </td>

            <td data-label="Registered">
                <?= htmlspecialchars($user['createdAt'], ENT_QUOTES, 'UTF-8') ?>
            </td>

<td data-label="Actions">
    <div class="g-table__actions">
    <a class="g-btn g-btn--ghost g-btn--small" href="../userProfile/profile.php?id=<?= (int) $user['id'] ?>">
        View Profile
    </a>

    <?php if ($user['role'] === 'admin'): ?>

        <span class="g-pill g-pill--admin">Protected</span>

    <?php else: ?>

        <a class="g-btn g-btn--ghost g-btn--small" href="index.php?page=editUser&id=<?= (int) $user['id'] ?>">
            <span class="g-ico g-ico--edit" aria-hidden="true"></span>
            Edit Profile and Settings
        </a>

        <form action="updateBanStatus.php" method="POST">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

            <input type="hidden" name="user_id"
                value="<?= (int) $user['id'] ?>">

           
    <?php if ((int) $user['isBanned'] === 1): ?>

    <p class="g-ban-reason">
        <strong>Ban reason:</strong>
        <?= htmlspecialchars($user['banReason'] ?? '', ENT_QUOTES, 'UTF-8') ?>
    </p>

    <button type="submit" name="action" value="unban" class="g-btn--small"
        onclick="return confirm('Are you sure you want to unban this user?');">
        <span class="g-ico g-ico--unban" aria-hidden="true"></span>
        Unban
    </button>

            <?php else: ?>

                <a class="g-btn g-btn--danger g-btn--small" href="index.php?page=banUser&id=<?= (int) $user['id'] ?>#banForm">
                    <span class="g-ico g-ico--ban" aria-hidden="true"></span>
                    Ban
                </a>

        <?php endif; ?>


        </form>

    <?php endif; ?>
    </div>
</td>

        </tr>
    <?php endforeach; ?>
</table>
</div>
