<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/bootstrap.php';

$currentPage = 'writeups';
$selectedSlug = isset($_GET['post']) ? trim((string) $_GET['post']) : '';
$selectedWriteup = $selectedSlug === '' ? null : find_writeup_by_slug($writeups, $selectedSlug);
$pageTitle = $selectedWriteup !== null
    ? $selectedWriteup['title'] . ' | Cybersecurity Portfolio'
    : 'Writeups | Cybersecurity Portfolio';

require_once __DIR__ . '/../app/views/layout-start.php';
?>
<?php if ($selectedWriteup !== null): ?>
    <section class="section-block">
        <p class="back-link"><a href="/writeups">&larr; Back to all writeups</a></p>
        <h1><?= e($selectedWriteup['title']); ?></h1>
        <p class="detail-meta"><?= e($selectedWriteup['date']); ?> / <?= e(implode(' / ', $selectedWriteup['tags'])); ?></p>
        <p><?= e($selectedWriteup['summary']); ?></p>

        <h2>Key Points</h2>
        <ul class="plain-list">
            <?php foreach ($selectedWriteup['key_points'] as $point): ?>
                <li><?= e($point); ?></li>
            <?php endforeach; ?>
        </ul>

        <p>
            Full long-form writeup content can be added directly in this page,
            or split into dedicated PHP files for each post.
        </p>
    </section>
<?php else: ?>
    <section class="section-block">
        <h1>All Writeups</h1>
        <div class="entry-list">
            <?php foreach ($writeups as $writeup): ?>
                <article class="entry-row">
                    <div class="entry-date"><?= e($writeup['date']); ?></div>
                    <div class="entry-main">
                        <h2>
                            <a href="/writeups/<?= e($writeup['slug']); ?>"><?= e($writeup['title']); ?></a>
                        </h2>
                        <p class="entry-summary"><?= e($writeup['summary']); ?></p>
                        <p class="entry-tags">/ <?= e(implode(' / ', $writeup['tags'])); ?> /</p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
