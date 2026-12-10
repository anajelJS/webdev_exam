<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

if (!isset($growumTheme) || ($growumTheme !== 'light' && $growumTheme !== 'dark')) {
    $growumTheme = 'light';
}
?>

<h2 class="g-section-title">Appearance</h2>

<?php if (($_GET['status'] ?? '') === 'saved'): ?>
    <p class="g-notice g-notice--success">Appearance saved. The theme is now used across Growum.</p>
<?php endif; ?>

<section class="g-card">

<p class="g-lede">Choose the theme every visitor sees. Light is the default.</p>

<form class="g-form" action="updateAppearance.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <fieldset class="g-choice-group g-theme-choices">
        <legend class="g-visually-hidden">Theme</legend>

        <label class="g-theme-choice">
            <input
                type="radio"
                name="theme"
                value="light"
                <?= $growumTheme === 'light' ? 'checked' : '' ?>
            >
            <span class="g-swatch" aria-hidden="true">
                <span style="background:#FAF5E8"></span>
                <span style="background:#8BA27A"></span>
                <span style="background:#E8B7B5"></span>
            </span>
            Light
        </label>

        <label class="g-theme-choice">
            <input
                type="radio"
                name="theme"
                value="dark"
                <?= $growumTheme === 'dark' ? 'checked' : '' ?>
            >
            <span class="g-swatch" aria-hidden="true">
                <span style="background:#18201B"></span>
                <span style="background:#A3C08D"></span>
                <span style="background:#F0A3B0"></span>
            </span>
            Dark
        </label>
    </fieldset>

    <div class="g-actions">
        <button type="submit">Save theme</button>
        <a class="g-btn g-btn--quiet" href="index.php?page=dashboard">Back to overview</a>
    </div>

</form>

</section>
