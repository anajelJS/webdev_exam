<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$userId || $userId < 1) {
    exit("Invalid user.");
}

$query = $pdo->prepare(
    "SELECT userAccount.id, userAccount.username,
            userAccount.isBanned, role.name AS role
     FROM userAccount
     INNER JOIN role ON userAccount.role_id = role.id
     WHERE userAccount.id = ?"
);

$query->execute([$userId]);

$targetUser = $query->fetch(PDO::FETCH_ASSOC);

if (!$targetUser || $targetUser['role'] === 'admin'
    || (int) $targetUser['isBanned'] === 1) {
    exit("This user cannot be banned.");
}
?>

<section class="g-card g-panel--danger g-admin-form" id="banForm">

<h2>Ban User</h2>

<p>
    You are about to ban
    <strong>
        <?= htmlspecialchars($targetUser['username'], ENT_QUOTES, 'UTF-8') ?>
    </strong>.
</p>

<form class="g-form" action="updateBanStatus.php" method="POST"
    onsubmit="return confirm('Are you sure you want to ban this user?');">

    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">

    <input type="hidden" name="user_id"
        value="<?= (int) $targetUser['id'] ?>">

    <div class="g-field">
        <label for="banReason">Reason for banning:</label>

        <textarea
            id="banReason"
            name="banReason"
            maxlength="500"
            placeholder="Enter a reason..."
            required
        ></textarea>
        <span class="g-field__hint">The user sees this reason when they try to log in.</span>
    </div>

    <div class="g-actions">
        <button type="submit" name="action" value="ban" class="g-btn--danger">
            <span class="g-ico g-ico--ban" aria-hidden="true"></span>
            Confirm Ban
        </button>

        <a class="g-btn g-btn--quiet" href="index.php?page=users">Cancel</a>
    </div>

</form>

</section>
