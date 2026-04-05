<?php
declare(strict_types=1);

$currentPage = 'about';
$pageTitle = 'About | Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';

$aboutBio = is_array($siteOwner['bio'] ?? null) ? $siteOwner['bio'] : [];
$aboutImage = (string) ($siteOwner['profile_image'] ?? '');
$hasAboutImage = $aboutImage !== '' && file_exists(__DIR__ . '/../' . $aboutImage);
$aboutInitials = owner_initials((string) $siteOwner['name']);
?>
<section class="section-block about-section">
    <div class="about-flow">
        <div class="about-media">
            <span class="about-photo" aria-hidden="<?= $hasAboutImage ? 'false' : 'true'; ?>">
                <?php if ($hasAboutImage): ?>
                    <img src="<?= e('/' . ltrim($aboutImage, '/')); ?>" alt="<?= e($siteOwner['name']); ?> profile picture">
                <?php else: ?>
                    <?= e($aboutInitials); ?>
                <?php endif; ?>
            </span>
            <div class="about-platform-icons" aria-label="Platform profiles">
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['github']); ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile">
                    <img src="/assets/icons/github.svg" alt="">
                </a>
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['tryhackme']); ?>" target="_blank" rel="noopener noreferrer" aria-label="TryHackMe profile">
                    <img src="/assets/icons/tryhackme.svg" alt="">
                </a>
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['hackthebox']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Hack The Box profile">
                    <img src="/assets/icons/hackthebox.svg" alt="">
                </a>
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['linkedin']); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile">
                    <img src="/assets/icons/linkedin.svg" alt="">
                </a>
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['discord_url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Discord profile">
                    <img src="/assets/icons/discord.svg" alt="">
                </a>
                <a class="about-platform-icon" href="<?= e($siteOwner['contact']['x']); ?>" target="_blank" rel="noopener noreferrer" aria-label="X profile">
                    <img src="/assets/icons/x.svg" alt="">
                </a>
            </div>
        </div>
        <h1>About Me</h1>
        <?php foreach ($aboutBio as $paragraph): ?>
            <p><?= e((string) $paragraph); ?></p>
        <?php endforeach; ?>
    </div>
</section>

<section class="section-block">
    <h1>Technical Interests</h1>
    <ul class="plain-list">
        <li>Cybersecurity research and practical attack/defense workflows</li>
        <li>Ethical hacking and system internals</li>
        <li>Robotics control systems, autonomous behavior, and mentoring</li>
        <li>Computer vision experiments for robotics use-cases</li>
    </ul>
</section>

<section class="section-block">
    <h1>Contact</h1>
    <ul class="plain-list compact">
        <li>Email: <a href="mailto:<?= e($siteOwner['contact']['email']); ?>"><?= e($siteOwner['contact']['email']); ?></a></li>
    </ul>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
