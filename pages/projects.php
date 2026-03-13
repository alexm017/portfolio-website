<?php
declare(strict_types=1);

$currentPage = 'projects';
$pageTitle = 'Projects | Cybersecurity Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';
?>
<section class="section-block">
    <h1>Project Articles</h1>
    <div class="entry-list">
        <?php foreach ($projects as $project): ?>
            <article class="entry-row project-row">
                <div class="entry-date"><?= e($project['date']); ?></div>
                <div class="entry-main">
                    <h2>
                        <?php if (!empty($project['repo_url'])): ?>
                            <a href="<?= e($project['repo_url']); ?>" target="_blank" rel="noopener noreferrer"><?= e($project['name']); ?></a>
                        <?php else: ?>
                            <?= e($project['name']); ?>
                        <?php endif; ?>
                    </h2>
                    <p class="entry-tags">/ <?= e($project['domain']); ?> / <?= e(comma_list($project['stack'])); ?> /</p>
                    <?php if (!empty($project['repo_url']) || !empty($project['live_url'])): ?>
                        <p class="detail-meta">
                            <?php if (!empty($project['repo_url'])): ?>
                                Repository:
                                <a href="<?= e($project['repo_url']); ?>" target="_blank" rel="noopener noreferrer">
                                    <?= e($project['repo_label'] ?? $project['repo_url']); ?>
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($project['repo_url']) && !empty($project['live_url'])): ?>
                                | 
                            <?php endif; ?>
                            <?php if (!empty($project['live_url'])): ?>
                                Live:
                                <a href="<?= e($project['live_url']); ?>" target="_blank" rel="noopener noreferrer"><?= e($project['live_url']); ?></a>
                            <?php endif; ?>
                        </p>
                    <?php endif; ?>
                    <p class="entry-summary"><?= e($project['summary']); ?></p>
                    <ul class="plain-list compact">
                        <?php foreach ($project['details'] as $detail): ?>
                            <li><?= e($detail); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
