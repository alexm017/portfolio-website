<?php
declare(strict_types=1);

$currentPage = 'about';
$pageTitle = 'About | Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';

$aboutBio = is_array($siteOwner['bio'] ?? null) ? $siteOwner['bio'] : [];
$aboutImage = (string) ($siteOwner['profile_image'] ?? '');
$hasAboutImage = $aboutImage !== '' && file_exists(__DIR__ . '/../' . $aboutImage);
$aboutInitials = owner_initials((string) $siteOwner['name']);
$aboutTagline = 'CTF player · Cybersecurity enthusiast';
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
            <p class="about-tagline"><?= e($aboutTagline); ?></p>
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
    <div class="about-platform-pills" aria-label="Platform profiles">
        <a class="about-platform-pill about-platform-pill--linkedin" href="<?= e($siteOwner['contact']['linkedin']); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn profile">
            <img src="/assets/icons/linkedin.svg" alt="">
            <span>LinkedIn</span>
        </a>
        <a class="about-platform-pill about-platform-pill--github" href="<?= e($siteOwner['contact']['github']); ?>" target="_blank" rel="noopener noreferrer" aria-label="GitHub profile">
            <img src="/assets/icons/github.svg" alt="">
            <span>GitHub</span>
        </a>
        <a class="about-platform-pill about-platform-pill--x" href="<?= e($siteOwner['contact']['x']); ?>" target="_blank" rel="noopener noreferrer" aria-label="X profile">
            <img src="/assets/icons/x.svg" alt="">
            <span>X</span>
        </a>
        <a class="about-platform-pill about-platform-pill--tryhackme" href="<?= e($siteOwner['contact']['tryhackme']); ?>" target="_blank" rel="noopener noreferrer" aria-label="TryHackMe profile">
            <img src="/assets/icons/tryhackme.svg" alt="">
            <span>TryHackMe</span>
        </a>
        <a class="about-platform-pill about-platform-pill--hackthebox" href="<?= e($siteOwner['contact']['hackthebox']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Hack The Box profile">
            <img src="/assets/icons/hackthebox.svg" alt="">
            <span>Hack The Box</span>
        </a>
        <a class="about-platform-pill about-platform-pill--discord" href="<?= e($siteOwner['contact']['discord_url']); ?>" target="_blank" rel="noopener noreferrer" aria-label="Discord profile">
            <img src="/assets/icons/discord.svg" alt="">
            <span>Discord</span>
        </a>
    </div>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
