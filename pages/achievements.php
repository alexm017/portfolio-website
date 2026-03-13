<?php
declare(strict_types=1);

$currentPage = 'achievements';
$pageTitle = 'Achievements | Cybersecurity Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';
?>
<div class="achievements-page">
    <section class="section-block">
        <h1>Cybersecurity Certifications</h1>
        <ul class="plain-list">
            <?php foreach ($certifications as $item): ?>
                <li><?= link_certifications($item, $certificationLinks); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <section class="section-block">
        <div class="timeline-heading">
            <h1>Timeline</h1>
            <a class="timeline-diplomas-link" href="/competitions-diplomas">
                <span>View Diplomas</span>
            </a>
        </div>
        <?php $timelineLinks = array_merge($certificationLinks, $achievementLinks); ?>
        <?php foreach ($achievementsByYear as $year => $items): ?>
            <h2 class="timeline-year"><?= e($year); ?></h2>
            <ul class="plain-list compact timeline-list">
                <?php foreach ($items as $entry): ?>
                    <li><?= link_certifications($entry, $timelineLinks); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </section>
</div>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
