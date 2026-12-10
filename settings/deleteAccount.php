<h2>Delete account</h2>
<p>
    Are you sure you want to delete your account?
    This action is permanent and cannot be undone.
    Your account information will be permanently deleted.
</p>

<form class="g-form" action="updateDeleteAccount.php" method="POST">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
    >

    <label class="g-check" for="confirmDelete">
        <input
            type="checkbox"
            id="confirmDelete"
            name="confirmDelete"
            required
        >
        I understand that my account will be permanently deleted.
    </label>

    <div class="g-actions">
        <button type="submit" name="deleteAccount" class="g-btn--danger">
            Permanently delete my account
        </button>
        <a class="g-btn g-btn--quiet" href="settings.php">
            Back
        </a>
    </div>
</form>
