<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/bootstrap.php';

$currentPage = 'projects';
$selectedSlug = isset($_GET['project']) ? trim((string) $_GET['project']) : '';
$selectedProject = $selectedSlug === '' ? null : find_project_by_slug($projects, $selectedSlug);

if ($selectedSlug !== '' && $selectedProject === null) {
    http_response_code(404);
    $pageTitle = 'Project Not Found | Portfolio';
} else {
    $pageTitle = $selectedProject !== null
        ? ((string) $selectedProject['name']) . ' | Portfolio'
        : 'Projects | Portfolio';
}

require_once __DIR__ . '/../app/views/layout-start.php';
?>
<?php if ($selectedSlug !== '' && $selectedProject === null): ?>
    <section class="section-block">
        <p class="back-link"><a href="/projects">&larr; Back to all projects</a></p>
        <h1>Project Not Found</h1>
        <p>The project article you requested does not exist.</p>
    </section>
<?php elseif ($selectedProject !== null): ?>
    <section class="section-block project-detail-section">
        <p class="back-link"><a href="/projects">&larr; Back to all projects</a></p>
        <?php
        $projectName = (string) ($selectedProject['name'] ?? '');
        $projectDate = (string) ($selectedProject['date'] ?? '');
        $projectArticleDate = trim((string) ($selectedProject['article_date'] ?? ''));
        if ($projectArticleDate === '') {
            $projectArticleDate = $projectDate;
        }
        $projectDomain = (string) ($selectedProject['domain'] ?? '');
        $projectDetails = is_array($selectedProject['details'] ?? null) ? $selectedProject['details'] : [];
        $firstImpression = $projectDetails[0] ?? '';
        $implementationDetails = array_slice($projectDetails, 1);
        $projectStoryRaw = is_array($selectedProject['article_story'] ?? null) ? $selectedProject['article_story'] : [];
        $projectStory = [];
        foreach ($projectStoryRaw as $paragraph) {
            $paragraphText = trim((string) $paragraph);
            if ($paragraphText !== '') {
                $projectStory[] = $paragraphText;
            }
        }
        $projectStackRaw = is_array($selectedProject['stack'] ?? null) ? $selectedProject['stack'] : [];
        $projectStack = [];
        foreach ($projectStackRaw as $stackItem) {
            $stackText = trim((string) $stackItem);
            if ($stackText !== '') {
                $projectStack[] = $stackText;
            }
        }
        $projectArticleMediaImage = trim((string) ($selectedProject['article_media_image'] ?? ''));
        $projectArticleMediaAlt = trim((string) ($selectedProject['article_media_alt'] ?? ''));
        $projectArticleMediaFit = trim((string) ($selectedProject['article_media_fit'] ?? ''));
        if ($projectArticleMediaFit !== 'contain') {
            $projectArticleMediaFit = 'cover';
        }
        $projectArticleMediaClass = $projectArticleMediaFit === 'contain'
            ? 'project-article-gif-space has-image is-contain'
            : 'project-article-gif-space has-image';
        if ($projectArticleMediaAlt === '' && $projectName !== '') {
            $projectArticleMediaAlt = $projectName . ' preview';
        }
        $currentProjectSlug = project_slug($selectedProject);
        $projectSlugs = array_map(
            static fn (array $project): string => project_slug($project),
            $projects
        );
        $currentProjectIndex = array_search($currentProjectSlug, $projectSlugs, true);
        $hasCurrentIndex = is_int($currentProjectIndex);
        $previousProjectSlug = ($hasCurrentIndex && $currentProjectIndex > 0)
            ? $projectSlugs[$currentProjectIndex - 1]
            : null;
        $nextProjectSlug = ($hasCurrentIndex && $currentProjectIndex < count($projectSlugs) - 1)
            ? $projectSlugs[$currentProjectIndex + 1]
            : null;
        ?>
        <article class="project-article project-article-page">
            <p class="project-article-eyebrow">Projects</p>
            <h1 class="project-article-title"><?= e($projectName); ?></h1>
            <p class="project-article-date"><?= e($projectArticleDate); ?></p>

            <div class="project-article-content">
                <?php if ($projectStory !== []): ?>
                    <?php if ($projectArticleMediaImage !== ''): ?>
                        <figure class="<?= e($projectArticleMediaClass); ?>">
                            <img src="<?= e($projectArticleMediaImage); ?>" alt="<?= e($projectArticleMediaAlt); ?>" loading="lazy" decoding="async">
                        </figure>
                    <?php else: ?>
                        <div class="project-article-gif-space" aria-hidden="true"></div>
                    <?php endif; ?>
                    <div class="project-article-story">
                        <?php foreach ($projectStory as $paragraph): ?>
                            <p><?= e($paragraph); ?></p>
                        <?php endforeach; ?>
                    </div>
                    <?php if (!empty($selectedProject['repo_url']) || !empty($selectedProject['live_url'])): ?>
                        <section class="project-article-section">
                            <h2>Project Links</h2>
                            <ul class="plain-list compact">
                                <?php if (!empty($selectedProject['repo_url'])): ?>
                                    <li>
                                        <a href="<?= e((string) $selectedProject['repo_url']); ?>" target="_blank" rel="noopener noreferrer">
                                            Repository
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if (!empty($selectedProject['live_url'])): ?>
                                    <li>
                                        <a href="<?= e((string) $selectedProject['live_url']); ?>" target="_blank" rel="noopener noreferrer">
                                            Live website
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </section>
                    <?php endif; ?>
                <?php else: ?>
                    <section class="project-article-section">
                        <h2>Introduction</h2>
                        <p>
                            This article covers the current state, engineering direction, and implementation decisions for
                            <?= e($projectName); ?> in <?= e($projectDomain !== '' ? strtolower($projectDomain) : 'practical software engineering'); ?>.
                        </p>
                    </section>

                    <?php if (is_string($firstImpression) && trim($firstImpression) !== ''): ?>
                        <section class="project-article-section">
                            <h2>Project direction</h2>
                            <p><?= e(trim($firstImpression)); ?></p>
                        </section>
                    <?php endif; ?>

                    <?php if ($implementationDetails !== []): ?>
                        <section class="project-article-section">
                            <h2>Implementation notes</h2>
                            <ul class="plain-list">
                                <?php foreach ($implementationDetails as $detail): ?>
                                    <li><?= e((string) $detail); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </section>
                    <?php endif; ?>

                    <?php if (!empty($selectedProject['repo_url']) || !empty($selectedProject['live_url'])): ?>
                        <section class="project-article-section">
                            <h2>Links</h2>
                            <ul class="plain-list compact">
                                <?php if (!empty($selectedProject['repo_url'])): ?>
                                    <li>
                                        Repository:
                                        <a href="<?= e((string) $selectedProject['repo_url']); ?>" target="_blank" rel="noopener noreferrer">
                                            <?= e((string) ($selectedProject['repo_label'] ?? $selectedProject['repo_url'])); ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                                <?php if (!empty($selectedProject['live_url'])): ?>
                                    <li>
                                        Live:
                                        <a href="<?= e((string) $selectedProject['live_url']); ?>" target="_blank" rel="noopener noreferrer">
                                            <?= e((string) $selectedProject['live_url']); ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            </ul>
                        </section>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if ($projectStack !== []): ?>
                    <section class="project-article-section">
                        <h2>Tech Stack</h2>
                        <ul class="project-chip-list" role="list">
                            <?php foreach ($projectStack as $stackItem): ?>
                                <li><?= e($stackItem); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endif; ?>

                <?php if ($previousProjectSlug !== null || $nextProjectSlug !== null): ?>
                    <div class="project-article-nav" aria-label="Project article navigation">
                        <?php if ($previousProjectSlug !== null): ?>
                            <a class="project-article-nav-btn" href="/projects/<?= e($previousProjectSlug); ?>">
                                <span aria-hidden="true">&larr;</span>
                                <span>Previous project</span>
                            </a>
                        <?php endif; ?>
                        <?php if ($nextProjectSlug !== null): ?>
                            <a class="project-article-nav-btn" href="/projects/<?= e($nextProjectSlug); ?>">
                                <span>Next project</span>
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
        <h1 class="projects-list-title">Projects</h1>
        <div class="entry-list">
            <?php foreach ($projects as $project): ?>
                <?php $projectSlug = project_slug($project); ?>
                <?php
                $projectSummaryParts = [];
                $projectSummaryBase = trim((string) ($project['summary'] ?? ''));
                if ($projectSummaryBase !== '') {
                    $projectSummaryParts[] = $projectSummaryBase;
                }
                $projectDetails = is_array($project['details'] ?? null) ? $project['details'] : [];
                foreach ($projectDetails as $detail) {
                    $detailText = trim((string) $detail);
                    if ($detailText !== '') {
                        $projectSummaryParts[] = $detailText;
                        break;
                    }
                }
                $projectSummary = trim(implode(' ', $projectSummaryParts));
                if ($projectSummary === '') {
                    $projectSummary = trim((string) ($project['domain'] ?? ''));
                }
                $projectStackRaw = is_array($project['stack'] ?? null) ? $project['stack'] : [];
                $projectStack = [];
                foreach ($projectStackRaw as $stackItem) {
                    $stackText = trim((string) $stackItem);
                    if ($stackText === '') {
                        continue;
                    }
                    $projectStack[] = $stackText;
                    if (count($projectStack) >= 6) {
                        break;
                    }
                }
                $projectDate = trim((string) ($project['date'] ?? ''));
                $projectYear = $projectDate;
                if (preg_match('/\b\d{4}\b/', $projectDate, $yearMatch) === 1) {
                    $projectYear = $yearMatch[0];
                }

                $projectListDate = trim((string) ($project['article_date'] ?? $projectDate));
                if (preg_match('/^[A-Za-z]{3,9}\s+\d{1,2},\s+\d{4}$/', $projectListDate) === 1) {
                    $parsedDate = DateTimeImmutable::createFromFormat('M j, Y', $projectListDate);
                    if (!$parsedDate instanceof DateTimeImmutable) {
                        $parsedDate = DateTimeImmutable::createFromFormat('F j, Y', $projectListDate);
                    }
                    if ($parsedDate instanceof DateTimeImmutable) {
                        $projectListDate = $parsedDate->format('F Y');
                    }
                } elseif (preg_match('/^[A-Za-z]{3,9},\s+\d{4}$/', $projectListDate) === 1) {
                    $parsedDate = DateTimeImmutable::createFromFormat('M, Y', $projectListDate);
                    if (!$parsedDate instanceof DateTimeImmutable) {
                        $parsedDate = DateTimeImmutable::createFromFormat('F, Y', $projectListDate);
                    }
                    if ($parsedDate instanceof DateTimeImmutable) {
                        $projectListDate = $parsedDate->format('F Y');
                    }
                }
                ?>
                <article class="entry-row project-row">
                    <div class="entry-date"><?= e($projectYear); ?></div>
                    <div class="entry-main">
                        <h2>
                            <a href="/projects/<?= e($projectSlug); ?>"><?= e((string) ($project['name'] ?? '')); ?></a>
                            <?php if ($projectListDate !== ''): ?>
                                <span class="project-title-date"><?= e($projectListDate); ?></span>
                            <?php endif; ?>
                        </h2>
                        <?php if ($projectStack !== []): ?>
                            <ul class="project-list-tech" role="list">
                                <?php foreach ($projectStack as $stackItem): ?>
                                    <li><?= e($stackItem); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <?php if ($projectSummary !== ''): ?>
                            <p class="entry-summary project-description"><?= e($projectSummary); ?></p>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
