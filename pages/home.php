<?php
declare(strict_types=1);

$currentPage = 'home';
$pageTitle = 'Home | Cybersecurity Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';
?>
<section class="section-block">
    <h1>Recent Writeups</h1>
    <div class="entry-list">
        <?php foreach (array_slice($writeups, 0, 4) as $writeup): ?>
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

<section class="section-block">
    <h1>Main Focus</h1>
    <ul class="plain-list">
        <?php foreach ($focusAreas as $area): ?>
            <li><?= e($area); ?></li>
        <?php endforeach; ?>
    </ul>
</section>

<section class="section-block">
    <h1>Current Direction</h1>
    <p>
        I am currently focused on practical security work, competition-level problem solving,
        and building projects where security, robotics, and software engineering overlap.
    </p>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
