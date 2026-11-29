<?php

if (!defined('GROWUM_ADMIN')) {
    http_response_code(403);
    exit("Access denied.");
}

require_once __DIR__ . '/../classes/platformInfo.php';

$platform = new PlatformInfo($pdo);
$platformInfo = $platform->get();
?>

<h2>Platform information</h2>

<?php if (($_GET['status'] ?? '') === 'saved'): ?>
    <p>Platform information saved.</p>
<?php endif; ?>

<?php if (!is_array($platformInfo)): ?>
    <p>
        Platform information has not been added to the database yet.
        The About page is still showing its original text.
        Add the platformInfo row in phpMyAdmin, then reload this page.
    </p>
    <?php return; ?>
<?php endif; ?>

<p>Write one community rule per line.</p>

<form action="updatePlatformInfo.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <label for="description">What Growum is</label>
    <br>
    <textarea id="description" name="description" rows="5" maxlength="2000"><?= htmlspecialchars($platformInfo['description'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <label for="mission">Mission</label>
    <br>
    <textarea id="mission" name="mission" rows="5" maxlength="2000"><?= htmlspecialchars($platformInfo['mission'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <label for="rules">Community rules</label>
    <br>
    <textarea id="rules" name="rules" rows="8" maxlength="2000"><?= htmlspecialchars($platformInfo['rules'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <label for="contact">Contact</label>
    <br>
    <textarea id="contact" name="contact" rows="4" maxlength="2000"><?= htmlspecialchars($platformInfo['contact'], ENT_QUOTES, 'UTF-8') ?></textarea>

    <br><br>

    <button type="submit">Save changes</button>

    <a href="index.php?page=dashboard">Back to overview</a>

</form>
