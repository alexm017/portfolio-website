<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

$currentPage = $currentPage ?? 'home';
$pageTitle = $pageTitle ?? page_title('Home');
$initials = owner_initials($siteOwner['name']);
$profileImage = (string) ($siteOwner['profile_image'] ?? '');
$hasProfileImage = $profileImage !== '' && file_exists(__DIR__ . '/../../' . $profileImage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Personal cybersecurity website with writeups, achievements, and engineering projects.">
    <meta name="theme-color" content="#121212">
    <title><?= e($pageTitle); ?></title>
    <link rel="stylesheet" href="assets/css/site.css">
</head>
<body>
    <header class="site-navbar">
        <div class="navbar-inner">
            <a class="navbar-brand" href="/">
                <span class="navbar-avatar" aria-hidden="<?= $hasProfileImage ? 'false' : 'true'; ?>">
                    <?php if ($hasProfileImage): ?>
                        <img src="<?= e($profileImage); ?>" alt="<?= e($siteOwner['name']); ?> profile picture">
                    <?php else: ?>
                        <?= e($initials); ?>
                    <?php endif; ?>
                </span>
                <span class="navbar-name"><?= e($siteOwner['name']); ?></span>
            </a>

            <nav class="main-nav" aria-label="Main navigation">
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
