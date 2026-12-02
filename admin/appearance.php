<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

if (!isset($growumTheme) || ($growumTheme !== 'light' && $growumTheme !== 'dark')) {
    $growumTheme = 'light';
}
?>

<h2>Appearance</h2>

<?php if (($_GET['status'] ?? '') === 'saved'): ?>
    <p>Appearance saved. The theme is now used across Growum.</p>
<?php endif; ?>

<p>Choose the theme every visitor sees. Light is the default.</p>

<form action="updateAppearance.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <label>
        <input
            type="radio"
            name="theme"
            value="light"
            <?= $growumTheme === 'light' ? 'checked' : '' ?>
        >
        Light
    </label>

    <br>

    <label>
        <input
            type="radio"
            name="theme"
            value="dark"
            <?= $growumTheme === 'dark' ? 'checked' : '' ?>
        >
        Dark
    </label>

    <br><br>

    <button type="submit">Save theme</button>

    <a href="index.php?page=dashboard">Back to overview</a>

</form>
