<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>


<h2>Change password</h2>

<form class="g-form" action="updatePassword.php" method="POST">

    <div class="g-field">
        <label for="currentPassword">Current password</label>
        <input
            type="password"
            id="currentPassword"
            name="currentPassword"
            placeholder="Current password"
            autocomplete="current-password"
            required
        >
    </div>

    <div class="g-field">
        <label for="newPassword">New password</label>
        <input
            type="password"
            id="newPassword"
            name="newPassword"
            placeholder="New password"
            autocomplete="new-password"
            required
        >
        <span class="g-field__hint">At least 8 characters. You will be logged out afterwards.</span>
    </div>

    <div class="g-field">
        <label for="confirmPassword">Confirm new password</label>
        <input
            type="password"
            id="confirmPassword"
            name="confirmPassword"
            placeholder="Confirm new password"
            autocomplete="new-password"
            required
        >
    </div>

    <input
    type="hidden"
    name="csrf_token"
    value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>"
    >

    <div class="g-actions">
        <button type="submit" name="changePassword">
            Change password
        </button>
        <a class="g-btn g-btn--quiet" href="settings.php">Back</a>
    </div>

</form>
