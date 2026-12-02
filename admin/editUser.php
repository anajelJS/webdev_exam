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

<h2>Edit Profile and Settings</h2>

<p>
    <a href="index.php?page=users">Back to Manage Users</a>
    |
    <a href="../userProfile/profile.php?id=<?= (int) $selectedUser['id'] ?>">
        View Profile
    </a>
</p>

<?php if ($status === 'bio'): ?>
    <p>Biography saved.</p>
<?php elseif ($status === 'username'): ?>
    <p>Username saved.</p>
<?php elseif ($status === 'removed'): ?>
    <p>Profile picture removed.</p>
<?php elseif ($status === 'bioinvalid'): ?>
    <p>Biography must be 500 characters or fewer.</p>
<?php elseif ($status === 'usernameinvalid'): ?>
    <p>Username must be 3–30 characters and use only letters, numbers, and underscores.</p>
<?php elseif ($status === 'taken'): ?>
    <p>That username is already taken.</p>
<?php elseif ($status === 'nopicture'): ?>
    <p>This user does not have a profile picture.</p>
<?php endif; ?>

<?php if ($isProtected): ?>
    <p>This account is protected.</p>
    <?php return; ?>
<?php endif; ?>

<p>
    <strong>Username:</strong>
    <?= htmlspecialchars($selectedUser['username'], ENT_QUOTES, 'UTF-8') ?>
</p>

<?php if ($hasSafePicture): ?>
    <img
        src="../uploads/<?= htmlspecialchars($pictureName, ENT_QUOTES, 'UTF-8') ?>"
        alt="Profile picture"
        width="120"
    >
<?php elseif (is_string($pictureName) && $pictureName !== ''): ?>
    <p>This profile picture cannot be displayed. You can still remove it.</p>
<?php else: ?>
    <p>No profile picture.</p>
<?php endif; ?>

<h3>Biography</h3>

<form action="updateUser.php" method="POST">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
    <input type="hidden" name="action" value="bio">

    <label for="bio">Biography:</label>
    <br>
    <textarea id="bio" name="bio" rows="5" maxlength="500"><?= htmlspecialchars($selectedUser['bio'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
    <br>
    <button type="submit">Save Biography</button>
</form>

<h3>Username</h3>

<form action="updateUser.php" method="POST">
    <input type="hidden" name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
    <input type="hidden" name="action" value="username">

    <label for="username">Username:</label>
    <br>
    <input
        type="text"
        id="username"
        name="username"
        value="<?= htmlspecialchars($selectedUser['username'], ENT_QUOTES, 'UTF-8') ?>"
        maxlength="30"
        required
    >
    <br>
    <button type="submit">Save Username</button>
</form>

<?php if ($hasSafePicture || (is_string($pictureName) && $pictureName !== '')): ?>
    <h3>Profile picture</h3>

    <form action="updateUser.php" method="POST">
        <input type="hidden" name="csrf_token"
            value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="user_id" value="<?= (int) $selectedUser['id'] ?>">
        <input type="hidden" name="action" value="removePicture">

        <button
            type="submit"
            onclick="return confirm('Remove this profile picture?');"
        >
            Remove Profile Picture
        </button>
    </form>
<?php endif; ?>
