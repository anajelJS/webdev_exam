<h2>Change username</h2>

<form class="g-form" action="updateUsername.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <div class="g-field">
        <label for="newUsername">New username</label>
        <input
            type="text"
            id="newUsername"
            name="newUsername"
            placeholder="New username"
            required
        >
    </div>

    <div class="g-actions">
        <button type="submit" name="changeUsername">
            Change username
        </button>
        <a class="g-btn g-btn--quiet" href="settings.php">Back</a>
    </div>
</form>
