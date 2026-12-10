<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

require_once __DIR__ . '/../classes/platformInfo.php';

$platform = new PlatformInfo($pdo);
$platformInfo = $platform->get();
?>

<h2 class="g-section-title">Platform information</h2>

<?php if (($_GET['status'] ?? '') === 'saved'): ?>
    <p class="g-notice g-notice--success">Platform information saved.</p>
<?php endif; ?>

<?php if (!is_array($platformInfo)): ?>
    <p class="g-notice">
        Platform information has not been added to the database yet.
        The About page is still showing its original text.
        Add the platformInfo row in phpMyAdmin, then reload this page.
    </p>
    <?php return; ?>
<?php endif; ?>

<section class="g-card">

<p class="g-lede">This text appears on the About page. Write one community rule per line.</p>

<form class="g-form" action="updatePlatformInfo.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="g-field">
        <label for="description">What Growum is</label>
        <textarea id="description" name="description" rows="5" maxlength="2000"><?= htmlspecialchars($platformInfo['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="g-field">
        <label for="mission">Mission</label>
        <textarea id="mission" name="mission" rows="5" maxlength="2000"><?= htmlspecialchars($platformInfo['mission'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="g-field">
        <label for="rules">Community rules</label>
        <textarea id="rules" name="rules" rows="8" maxlength="2000"><?= htmlspecialchars($platformInfo['rules'], ENT_QUOTES, 'UTF-8') ?></textarea>
        <span class="g-field__hint">One rule per line.</span>
    </div>

    <div class="g-field">
        <label for="contact">Contact</label>
        <textarea id="contact" name="contact" rows="4" maxlength="2000"><?= htmlspecialchars($platformInfo['contact'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="g-actions">
        <button type="submit">Save changes</button>
        <a class="g-btn g-btn--quiet" href="index.php?page=dashboard">Back to overview</a>
    </div>

</form>

</section>
