<?php
declare(strict_types=1);

$currentPage = 'home';
$pageTitle = 'Home | Portfolio';
require_once __DIR__ . '/../app/core/bootstrap.php';

$activityTimestamp = static function (string $rawDate): int {
    $normalized = trim(str_replace(',', '', $rawDate));
    $normalized = str_replace('Septemeber', 'September', $normalized);
    $normalized = preg_replace('/\s+/', ' ', $normalized) ?? $normalized;

    if (preg_match('/^\d{4}$/', $normalized) === 1) {
        return strtotime($normalized . '-12-31') ?: 0;
    }

    $timestamp = strtotime($normalized);
    if ($timestamp !== false) {
        return (int) $timestamp;
    }

    if (preg_match('/\b(\d{4})\b/', $normalized, $yearMatch) === 1) {
        return strtotime($yearMatch[1] . '-12-31') ?: 0;
    }

    return 0;
};

$projectActivity = [];
$writeupActivity = [];

foreach ($writeups as $writeup) {
    $date = trim((string) ($writeup['date'] ?? ''));
    $tags = is_array($writeup['tags'] ?? null) ? $writeup['tags'] : [];
    $writeupActivity[] = [
        'type' => 'Writeup',
        'kind' => 'CTF Writeup',
        'date' => $date,
        'sort_key' => $activityTimestamp($date),
        'title' => trim((string) ($writeup['title'] ?? 'Untitled writeup')),
        'href' => '/writeups/' . trim((string) ($writeup['slug'] ?? '')),
        'summary' => trim((string) ($writeup['summary'] ?? '')),
        'meta' => comma_list($tags),
    ];
}

foreach ($projects as $project) {
    $displayDate = trim((string) ($project['article_date'] ?? ($project['date'] ?? '')));
    if ($displayDate === '') {
        $displayDate = trim((string) ($project['date'] ?? ''));
    }
    $projectActivity[] = [
        'type' => 'Project',
        'kind' => 'Projects',
        'date' => $displayDate,
        'sort_key' => $activityTimestamp($displayDate),
        'title' => trim((string) ($project['name'] ?? 'Untitled project')),
        'href' => '/projects/' . project_slug($project),
        'summary' => trim((string) ($project['summary'] ?? '')),
        'meta' => trim((string) ($project['domain'] ?? '')),
    ];
}

usort(
    $writeupActivity,
    static fn (array $a, array $b): int =>
        ($b['sort_key'] <=> $a['sort_key']) ?: strcmp((string) $a['title'], (string) $b['title'])
);
usort(
    $projectActivity,
    static fn (array $a, array $b): int =>
        ($b['sort_key'] <=> $a['sort_key']) ?: strcmp((string) $a['title'], (string) $b['title'])
);

$writeupActivity = array_slice($writeupActivity, 0, 4);
$projectActivity = array_slice($projectActivity, 0, 4);

$recentActivity = array_merge($projectActivity, $writeupActivity);
usort(
    $recentActivity,
    static fn (array $a, array $b): int =>
        ($b['sort_key'] <=> $a['sort_key']) ?: strcmp((string) $a['title'], (string) $b['title'])
);

require_once __DIR__ . '/../app/views/layout-start.php';
?>
<section class="section-block">
    <h1>Recent Activity</h1>
    <div class="entry-list">
        <?php foreach ($recentActivity as $item): ?>
            <article class="entry-row">
                <div class="entry-date">
                    <?= e((string) ($item['date'] ?? '')); ?>
                    <?php
                    $itemKind = trim((string) ($item['kind'] ?? ''));
                    $itemKindHref = '';
                    if ($itemKind === 'Projects') {
                        $itemKindHref = '/projects';
                    } elseif ($itemKind === 'CTF Writeup') {
                        $itemKindHref = '/writeups';
                    }
                    ?>
                    <?php if ($itemKind !== ''): ?>
                        <span class="entry-date-kind">
                            <?php if ($itemKindHref !== ''): ?>
                                <a href="<?= e($itemKindHref); ?>"><?= e($itemKind); ?></a>
                            <?php else: ?>
                                <?= e($itemKind); ?>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                </div>
                <div class="entry-main">
                    <h2>
                        <a href="<?= e((string) ($item['href'] ?? '#')); ?>"><?= e((string) ($item['title'] ?? '')); ?></a>
                    </h2>
                    <p class="entry-summary"><?= e((string) ($item['summary'] ?? '')); ?></p>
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
    <p class="home-about-link">Go to <a href="/about">About Me</a>.</p>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
