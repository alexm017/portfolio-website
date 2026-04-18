<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

$currentPage = $currentPage ?? 'home';
$pageTitle = $pageTitle ?? page_title('Home');
$initials = owner_initials($siteOwner['name']);
$profileImage = (string) ($siteOwner['profile_image'] ?? '');
$hasProfileImage = $profileImage !== '' && file_exists(__DIR__ . '/../../' . $profileImage);
$siteCssPath = __DIR__ . '/../../assets/css/site.css';
$siteCssVersion = is_file($siteCssPath) ? (string) filemtime($siteCssPath) : '1';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal cybersecurity website with writeups, achievements, and engineering projects.">
    <meta name="theme-color" content="#121212">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&display=swap" rel="stylesheet">
    <title><?= e($pageTitle); ?></title>
    <link rel="icon" type="image/x-icon" href="/assets/images/profile-picture.ico">
    <link rel="stylesheet" href="/assets/css/site.css?v=<?= e($siteCssVersion); ?>">
</head>
<body class="page-<?= e($currentPage); ?>">
    <header class="site-navbar">
        <div class="navbar-inner">
            <a class="navbar-brand" href="/">
                <span class="navbar-avatar" aria-hidden="<?= $hasProfileImage ? 'false' : 'true'; ?>">
                    <?php if ($hasProfileImage): ?>
                        <img src="<?= e('/' . ltrim($profileImage, '/')); ?>" alt="<?= e($siteOwner['name']); ?> profile picture">
                    <?php else: ?>
                        <?= e($initials); ?>
                    <?php endif; ?>
                </span>
                <span class="navbar-name"><?= e($siteOwner['name']); ?></span>
            </a>

            <div class="mobile-nav-toggle" id="mobile-nav-toggle">
                <button type="button" aria-label="Toggle navigation" aria-controls="sidebar" aria-expanded="false">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </button>
            </div>

            <nav class="main-nav" id="sidebar" aria-label="Main navigation">
                <ul>
                    <?php foreach ($navItems as $item): ?>
                        <?php
                        $label = (string) ($item['label'] ?? '');
                        $mobileLabel = (string) ($item['mobile_label'] ?? $label);
                        ?>
                        <li class="<?= e(nav_class($item['key'], $currentPage)); ?>">
                            <a href="<?= e($item['href']); ?>">
                                <span class="nav-label-full"><?= e($label); ?></span>
                                <span class="nav-label-short"><?= e($mobileLabel); ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>
        </div>
    </header>

    <div class="layout-shell">
        <main class="content-area">
