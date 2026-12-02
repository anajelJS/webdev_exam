
<h2>Create a Post 🌱</h2>

<?php if (($_GET['status'] ?? '') === 'limited'): ?>
    <p>You can publish 5 posts every 10 minutes. Please wait and try again.</p>
<?php endif; ?>

<form action="posts/uploadPost.php" method="POST" enctype="multipart/form-data"> <!--enctype="multipart/form-data" tells the browser that this form can send files, not just text.-->
<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>
    <label for="content">What's on your mind?</label>
    <br>

    <textarea
        name="content"
        id="content"
        maxlength="2000"
        placeholder="Share something with the community..."
    ></textarea>

    <br>

    <label for="image">Add an image (optional)</label>
    <br>
    <input
        type="file"
        name="image"
        id="image"
        accept="image/jpeg,image/png,image/webp"
    >
    <br>

<br>
    <button type="submit" name="publishPost">
        Publish Post
    </button>

</form>

<a href="home.php">Cancel</a>