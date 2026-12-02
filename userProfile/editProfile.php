<?php
session_start();
require_once '../includes/connection.php';
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
require_once '../classes/auth.php';
$auth = new Auth();
$auth->requireLogin($pdo);

require_once __DIR__ . '/../includes/theme.php';
?>

<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($growumTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit profile | Growum</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<h2>Edit your profile</h2>

<h3>Change profile picture</h3>

<form action="updatePicture.php" method="POST" enctype="multipart/form-data"> <!-- IMPORTANT: enctypetells the browser to use the correct format for sending files.-->

    <label for="profilePicture">Choose a profile picture:</label>

    <input
        type="file"
        name="profilePicture"
        id="profilePicture"
        accept="image/jpeg,image/png,image/webp"
        required
    >

    <button type="submit" name="uploadPicture">
        Upload picture
    </button>

</form>

<form action="updateBio.php" method="POST">

    <label for="bio">Your bio:</label>
    <br>

    <textarea
        name="bio"
        id="bio"
        maxlength="500"
        placeholder="Tell us a little about yourself..."
    ></textarea>

    <br>

    <button type="submit" name="updateBio">
        Save bio
    </button>

</form>

<a href="profile.php">Cancel</a>

</body>

</html>