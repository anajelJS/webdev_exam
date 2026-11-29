<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About | Growum</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main>

        <?php include 'includes/components/aboutContent.php'; ?>

        <a href="index.php">Home</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="home.php">Feed</a>
        <?php else: ?>
            <a href="login.php">Log in</a>
        <?php endif; ?>

    </main>

</body>

</html>
