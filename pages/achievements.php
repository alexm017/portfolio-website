<?php
declare(strict_types=1);

$currentPage = 'achievements';
$pageTitle = 'Achievements | Portfolio';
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
                    <?php
                    $entryText = (string) $entry;
                    $entryNoEmoji = preg_replace('/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}]/u', '', $entryText);
                    if (!is_string($entryNoEmoji)) {
                        $entryNoEmoji = $entryText;
                    }
                    $entryNoEmoji = preg_replace('/\s{2,}/', ' ', trim($entryNoEmoji)) ?? trim($entryNoEmoji);
                    ?>
                    <li><?= link_certifications($entryNoEmoji, $timelineLinks); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </section>
</div>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
