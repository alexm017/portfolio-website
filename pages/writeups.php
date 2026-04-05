<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/bootstrap.php';

$currentPage = 'writeups';
$selectedSlug = isset($_GET['post']) ? trim((string) $_GET['post']) : '';
$selectedWriteup = $selectedSlug === '' ? null : find_writeup_by_slug($writeups, $selectedSlug);

if ($selectedSlug !== '' && $selectedWriteup === null) {
    http_response_code(404);
    $pageTitle = 'Writeup Not Found | Portfolio';
} else {
    $pageTitle = $selectedWriteup !== null
        ? ((string) $selectedWriteup['title']) . ' | Portfolio'
        : 'Writeups | Portfolio';
}

require_once __DIR__ . '/../app/views/layout-start.php';
?>
<?php if ($selectedSlug !== '' && $selectedWriteup === null): ?>
    <section class="section-block">
        <p class="back-link"><a href="/writeups">&larr; Back to all writeups</a></p>
        <h1>Writeup Not Found</h1>
        <p>The writeup article you requested does not exist.</p>
    </section>
<?php elseif ($selectedWriteup !== null): ?>
    <section class="section-block project-detail-section">
        <p class="back-link"><a href="/writeups">&larr; Back to all writeups</a></p>
        <?php
        $writeupTitle = (string) ($selectedWriteup['title'] ?? '');
        $writeupDate = trim((string) ($selectedWriteup['date'] ?? ''));
        $writeupSummary = trim((string) ($selectedWriteup['summary'] ?? ''));
        $writeupTags = is_array($selectedWriteup['tags'] ?? null) ? $selectedWriteup['tags'] : [];
        $writeupKeyPoints = is_array($selectedWriteup['key_points'] ?? null) ? $selectedWriteup['key_points'] : [];
        $writeupSlugs = array_map(
            static fn (array $writeup): string => trim((string) ($writeup['slug'] ?? '')),
            $writeups
        );
        $currentWriteupIndex = array_search($selectedSlug, $writeupSlugs, true);
        $hasCurrentIndex = is_int($currentWriteupIndex);
        $previousWriteupSlug = ($hasCurrentIndex && $currentWriteupIndex > 0)
            ? $writeupSlugs[$currentWriteupIndex - 1]
            : null;
        $nextWriteupSlug = ($hasCurrentIndex && $currentWriteupIndex < count($writeupSlugs) - 1)
            ? $writeupSlugs[$currentWriteupIndex + 1]
            : null;
        ?>
        <article class="project-article project-article-page">
            <p class="project-article-eyebrow">Writeups</p>
            <h1 class="project-article-title"><?= e($writeupTitle); ?></h1>
            <p class="project-article-date"><?= e($writeupDate); ?></p>

            <div class="project-article-content">
                <?php if ($writeupSummary !== ''): ?>
                    <section class="project-article-section">
                        <h2>Introduction</h2>
                        <p><?= e($writeupSummary); ?></p>
                    </section>
                <?php endif; ?>

                <?php if ($writeupTags !== []): ?>
                    <section class="project-article-section">
                        <h2>Topics</h2>
                        <p class="project-article-topics"><?= e(comma_list($writeupTags)); ?></p>
                    </section>
                <?php endif; ?>

                <?php if ($writeupKeyPoints !== []): ?>
                    <section class="project-article-section">
                        <h2>Key points</h2>
                        <ul class="plain-list">
                            <?php foreach ($writeupKeyPoints as $point): ?>
                                <li><?= e((string) $point); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if ($previousWriteupSlug !== null || $nextWriteupSlug !== null): ?>
                    <div class="project-article-nav" aria-label="Writeup article navigation">
                        <?php if ($previousWriteupSlug !== null): ?>
                            <a class="project-article-nav-btn" href="/writeups/<?= e($previousWriteupSlug); ?>">
                                <span aria-hidden="true">&larr;</span>
                                <span>Previous writeup</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($nextWriteupSlug !== null): ?>
                            <a class="project-article-nav-btn" href="/writeups/<?= e($nextWriteupSlug); ?>">
                                <span>Next writeup</span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </article>
    </section>
<?php else: ?>
    <section class="section-block">
        <h1 class="projects-list-title">Writeups</h1>
        <?php if ($writeups === []): ?>
            <p>No writeups posted yet.</p>
        <?php else: ?>
            <div class="entry-list">
                <?php foreach ($writeups as $writeup): ?>
                    <?php
                    $writeupDate = trim((string) ($writeup['date'] ?? ''));
                    $writeupYear = $writeupDate;
                    if (preg_match('/\b\d{4}\b/', $writeupDate, $yearMatch) === 1) {
                        $writeupYear = $yearMatch[0];
                    }
                    $writeupListDate = $writeupDate;
                    if (preg_match('/^[A-Za-z]{3,9},\s+\d{4}$/', $writeupListDate) === 1) {
                        $parsedDate = DateTimeImmutable::createFromFormat('M, Y', $writeupListDate);
                        if (!$parsedDate instanceof DateTimeImmutable) {
                            $parsedDate = DateTimeImmutable::createFromFormat('F, Y', $writeupListDate);
                        }
                        if ($parsedDate instanceof DateTimeImmutable) {
                            $writeupListDate = $parsedDate->format('F Y');
                        }
                    }
                    $writeupSummaryParts = [];
                    $baseSummary = trim((string) ($writeup['summary'] ?? ''));
                    if ($baseSummary !== '') {
                        $writeupSummaryParts[] = $baseSummary;
                    }
                    $keyPoints = is_array($writeup['key_points'] ?? null) ? $writeup['key_points'] : [];
                    foreach ($keyPoints as $point) {
                        $pointText = trim((string) $point);
                        if ($pointText !== '') {
                            $writeupSummaryParts[] = $pointText;
                            break;
                        }
                    }
                    $writeupSummary = trim(implode(' ', $writeupSummaryParts));
                    ?>
                    <article class="entry-row project-row">
                        <div class="entry-date"><?= e($writeupYear); ?></div>
                        <div class="entry-main">
                            <h2>
                                <a href="/writeups/<?= e($writeup['slug']); ?>"><?= e($writeup['title']); ?></a>
                                <?php if ($writeupListDate !== ''): ?>
                                    <span class="project-title-date"><?= e($writeupListDate); ?></span>
                                <?php endif; ?>
                            </h2>
                            <?php if ($writeupSummary !== ''): ?>
                                <p class="entry-summary project-description"><?= e($writeupSummary); ?></p>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
