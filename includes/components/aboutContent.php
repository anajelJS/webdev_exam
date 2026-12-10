<?php
$hasPlatformInfo = isset($platformInfo) && is_array($platformInfo);
?>

<div class="g-about">

<section class="g-card g-card--framed g-about__hero">
    <h1>About Growum</h1>
    <p class="g-lede">A slower space to grow together.</p>
</section>

<section class="g-card g-about__section">
    <h3>What Growum is</h3>

    <?php if ($hasPlatformInfo): ?>
        <p><?= nl2br(htmlspecialchars($platformInfo['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php else: ?>
        <p>
            Growum is a small social platform for sharing short posts, comments, and likes.
            It was built as a first-semester web development project.
        </p>
    <?php endif; ?>
</section>

<section class="g-card g-about__section">
    <h3>Mission</h3>

    <?php if ($hasPlatformInfo): ?>
        <p><?= nl2br(htmlspecialchars($platformInfo['mission'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php else: ?>
        <p>
            Growum is meant to reduce doomscrolling and encourage intentional social media use.
            The feed is a simple list of posts. You share something, read a few posts, and then leave.
            It is not an endless recommendation system.
        </p>
    <?php endif; ?>
</section>

<section class="g-card g-about__section">
    <h3>Community rules</h3>

    <ul class="g-rules">
        <?php if ($hasPlatformInfo): ?>
            <?php foreach (explode("\n", $platformInfo['rules']) as $rule): ?>
                <?php $rule = trim($rule); ?>
                <?php if ($rule === '') { continue; } ?>
                <li><?= htmlspecialchars($rule, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li>Be respectful. Harassment, hate, and threats are not allowed.</li>
            <li>Post your own content. Do not share someone else's private information.</li>
            <li>Keep posts and comments relevant and honest.</li>
            <li>Administrators can edit or remove posts and comments, and can ban accounts that break these rules.</li>
        <?php endif; ?>
    </ul>
</section>

<section class="g-card g-about__section">
    <h3>Contact</h3>

    <?php if ($hasPlatformInfo): ?>
        <p><?= nl2br(htmlspecialchars($platformInfo['contact'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php else: ?>
        <p>
            Growum is a coursework project. It does not have a public email address, help desk, or support channel.
            Questions about the project belong with the course.
        </p>
    <?php endif; ?>
</section>

</div>
