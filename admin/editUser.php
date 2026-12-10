<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

$userId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$userId || $userId < 1) {
    exit("Invalid user ID.");
}

$query = $pdo->prepare(
    "SELECT
        userAccount.id,
        userAccount.username,
        userAccount.bio,
        userAccount.profilePicture,
        role.name AS role
     FROM userAccount
     INNER JOIN role
         ON userAccount.role_id = role.id
     WHERE userAccount.id = ?"
);

$query->execute([$userId]);
$selectedUser = $query->fetch(PDO::FETCH_ASSOC);

if (!$selectedUser) {
    exit("User not found.");
}

$isProtected = $selectedUser['role'] === 'admin'
    || (int) $selectedUser['id'] === (int) $_SESSION['user_id'];

$pictureName = $selectedUser['profilePicture'] ?? '';
$hasSafePicture = is_string($pictureName)
    && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/', $pictureName) === 1;

$status = $_GET['status'] ?? '';
?>

<h2 class="g-section-title">Edit Profile and Settings</h2>

<div class="g-actions">
    <a class="g-btn g-btn--ghost g-btn--small" href="index.php?page=users">
        <span class="g-ico g-ico--back" aria-hidden="true"></span>
        Back to Manage Users
    </a>
    <a class="g-btn g-btn--ghost g-btn--small" href="../userProfile/profile.php?id=<?= (int) $selectedUser['id'] ?>">
        View Profile
    </a>
</div>

<div class="g-admin-form">
<?php if ($status === 'bio'): ?>
    <p class="g-notice g-notice--success">Biography saved.</p>
<?php elseif ($status === 'username'): ?>
    <p class="g-notice g-notice--success">Username saved.</p>
<?php elseif ($status === 'removed'): ?>
    <p class="g-notice g-notice--success">Profile picture removed.</p>
<?php elseif ($status === 'bioinvalid'): ?>
    <p class="g-notice g-notice--error">Biography must be 500 characters or fewer.</p>
<?php elseif ($status === 'usernameinvalid'): ?>
    <p class="g-notice g-notice--error">Username must be 3–30 characters and use only letters, numbers, and underscores.</p>
<?php elseif ($status === 'taken'): ?>
    <p class="g-notice g-notice--error">That username is already taken.</p>
<?php elseif ($status === 'nopicture'): ?>
    <p class="g-notice g-notice--error">This user does not have a profile picture.</p>
<?php endif; ?>
</div>

<?php if ($isProtected): ?>
    <p class="g-notice">This account is protected.</p>
    <?php return; ?>
<?php endif; ?>

<section class="g-card g-panel">
    <div class="g-post__header">
        <?php if ($hasSafePicture): ?>
            <img
                class="g-avatar g-avatar--lg"
                src="../uploads/<?= htmlspecialchars($pictureName, ENT_QUOTES, 'UTF-8') ?>"
                alt="Profile picture"
                width="120"
            >
        <?php endif; ?>
        <div>
            <p class="g-post__time">Username</p>
            <strong class="g-post__name"><?= htmlspecialchars($selectedUser['username'], ENT_QUOTES, 'UTF-8') ?></strong>
        </div>
    </div>

    <?php if (!$hasSafePicture && is_string($pictureName) && $pictureName !== ''): ?>
        <p>This profile picture cannot be displayed. You can still remove it.</p>
    <?php elseif (!$hasSafePicture): ?>
        <p class="g-lede">No profile picture.</p>
    <?php endif; ?>
</section>

<section class="g-card g-panel">
<h3>Biography</h3>

<form class="g-form" action="updateUser.php" method="POST">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
    <input type="hidden" name="action" value="bio">

    <div class="g-field">
        <label for="bio">Biography:</label>
        <textarea id="bio" name="bio" rows="5" maxlength="500"><?= htmlspecialchars($selectedUser['bio'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>
    <button type="submit">Save Biography</button>
</form>
</section>

<section class="g-card g-panel">
<h3>Username</h3>

<form class="g-form" action="updateUser.php" method="POST">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
    <input type="hidden" name="action" value="username">

    <div class="g-field">
        <label for="username">Username:</label>
        <input
            type="text"
            id="username"
            name="username"
            value="<?= htmlspecialchars($selectedUser['username'], ENT_QUOTES, 'UTF-8') ?>"
            maxlength="30"
            required
        >
    </div>
    <button type="submit">Save Username</button>
</form>
</section>

<?php if ($hasSafePicture || (is_string($pictureName) && $pictureName !== '')): ?>
    <section class="g-card g-panel g-panel--danger">
    <h3>Profile picture</h3>

    <form action="updateUser.php" method="POST">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
        <input type="hidden" name="action" value="removePicture">

        <button
            type="submit"
            class="g-btn--danger"
            onclick="return confirm('Remove this profile picture?');"
        >
            <span class="g-ico g-ico--delete" aria-hidden="true"></span>
            Remove Profile Picture
        </button>
    </form>
    </section>
<?php endif; ?>
