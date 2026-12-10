<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once '../includes/connection.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
require_once '../classes/auth.php';
$auth = new Auth();
$auth->requireLogin($pdo);

require_once __DIR__ . '/../includes/theme.php';

$growumBase = '../';
$growumNav = 'profile';

$editStatusMessages = [
    'invalid' => 'Your bio can be up to 500 characters.',
    'error' => 'Something went wrong. Please try again.',
    'noFile' => 'Choose a picture to upload.',
    'uploadError' => 'The picture could not be uploaded. Please try again.',
    'tooLarge' => 'Profile pictures must be smaller than 2 MB.',
    'invalidType' => 'Only JPG, PNG and WebP pictures are allowed.',
    'saveError' => 'The picture could not be saved. Please try again.',
];
$editStatus = $_GET['status'] ?? '';
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit profile | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="g-body g-has-tabbar">

<?php include __DIR__ . '/../includes/components/siteHeader.php'; ?>

<main id="main" class="g-main g-main--narrow">

<a class="g-backlink" href="profile.php">
    <span class="g-ico g-ico--back" aria-hidden="true"></span>
    Back to profile
</a>

<div class="g-page-head">
    <h1>Edit your profile</h1>
</div>

<?php if (is_string($editStatus) && isset($editStatusMessages[$editStatus])): ?>
    <p class="g-notice g-notice--error"><?= htmlspecialchars($editStatusMessages[$editStatus], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<section class="g-card g-panel">

<h2>Change profile picture</h2>

<form class="g-form" action="updatePicture.php" method="POST" enctype="multipart/form-data"> <!-- IMPORTANT: enctypetells the browser to use the correct format for sending files.-->

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="g-field">
        <label for="profilePicture">Choose a profile picture:</label>

        <input
            type="file"
            name="profilePicture"
            id="profilePicture"
            accept="image/jpeg,image/png,image/webp"
            required
        >
        <span class="g-field__hint">JPG, PNG or WebP, up to 2 MB.</span>
    </div>

    <button type="submit" name="uploadPicture">
        <span class="g-ico g-ico--image" aria-hidden="true"></span>
        Upload picture
    </button>

</form>

</section>

<section class="g-card g-panel">

<h2>Your bio</h2>

<form class="g-form" action="updateBio.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="g-field">
        <label for="bio">Your bio:</label>

        <textarea
            name="bio"
            id="bio"
            maxlength="500"
            placeholder="Tell us a little about yourself..."
        ></textarea>
        <span class="g-field__hint">Up to 500 characters. Saving replaces your current bio.</span>
    </div>

    <div class="g-actions">
        <button type="submit" name="updateBio">
            Save bio
        </button>
        <a class="g-btn g-btn--quiet" href="profile.php">Cancel</a>
    </div>

</form>

</section>

</main>

<?php include __DIR__ . '/../includes/components/siteFooter.php'; ?>

</body>

</html>