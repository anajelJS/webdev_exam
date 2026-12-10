
<?php $createStatus = $_GET['status'] ?? ''; ?>

<section class="g-card g-card--framed g-compose">

<h1 class="g-section-title">Create a Post</h1>

<?php if ($createStatus === 'limited'): ?>
    <p class="g-notice g-notice--error">You can publish 5 posts every 10 minutes. Please wait and try again.</p>
<?php elseif ($createStatus === 'invalid'): ?>
    <p class="g-notice g-notice--error">Write something or add an image. Posts can be up to 2000 characters.</p>
<?php elseif ($createStatus === 'success'): ?>
    <p class="g-notice g-notice--success">Your post is up! <a href="home.php">See it in the feed</a>.</p>
<?php endif; ?>

<form class="g-form" action="posts/uploadPost.php" method="POST" enctype="multipart/form-data"> <!--enctype="multipart/form-data" tells the browser that this form can send files, not just text.-->
<input
    type="hidden"
    name="csrf_token"
    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
>
    <div class="g-field">
        <label for="content">What's on your mind?</label>

        <textarea
            name="content"
            id="content"
            maxlength="2000"
            placeholder="Share something with the community..."
        ></textarea>
    </div>

    <div class="g-field">
        <label for="image">
            <span class="g-ico g-ico--image" aria-hidden="true"></span>
            Add an image (optional)
        </label>
        <input
            type="file"
            name="image"
            id="image"
            accept="image/jpeg,image/png,image/webp"
        >
        <span class="g-field__hint">JPG, PNG or WebP, up to 2 MB.</span>
    </div>

    <div class="g-actions">
        <button type="submit" name="publishPost" class="g-btn--leafy">
            Publish Post
        </button>
        <a class="g-btn g-btn--quiet" href="home.php">Cancel</a>
    </div>

</form>

</section>
