<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/core/bootstrap.php';
require_once __DIR__ . '/../app/core/admin-auth.php';

function admin_page_redirect(string $path, string $status): void
{
    header('Location: ' . $path . '?status=' . rawurlencode($status), true, 303);
    exit;
}

function admin_page_parse_lines(string $value): array
{
    $parts = preg_split('/\r\n|\r|\n/', $value);
    if (!is_array($parts)) {
        return [];
    }

    $clean = [];
    foreach ($parts as $part) {
        $item = trim($part);
        if ($item !== '') {
            $clean[] = $item;
        }
    }

    return $clean;
}

function admin_page_parse_csv(string $value): array
{
    $parts = array_map('trim', explode(',', $value));
    $clean = [];
    foreach ($parts as $part) {
        if ($part !== '') {
            $clean[] = $part;
        }
    }

    return $clean;
}

function admin_page_project_slug_exists(array $projects, string $slug): bool
{
    foreach ($projects as $project) {
        if (project_slug($project) === $slug) {
            return true;
        }
    }

    return false;
}

function admin_page_writeup_slug_exists(array $writeups, string $slug): bool
{
    foreach ($writeups as $writeup) {
        if (trim((string) ($writeup['slug'] ?? '')) === $slug) {
            return true;
        }
    }

    return false;
}

function admin_page_find_project_index(array $projects, string $slug): ?int
{
    foreach ($projects as $index => $project) {
        if (project_slug($project) === $slug) {
            return $index;
        }
    }

    return null;
}

function admin_page_find_writeup_index(array $writeups, string $slug): ?int
{
    foreach ($writeups as $index => $writeup) {
        $currentSlug = slugify((string) ($writeup['slug'] ?? ''));
        if ($currentSlug === $slug) {
            return $index;
        }
    }

    return null;
}

function admin_page_project_slug_exists_except(array $projects, string $slug, int $exceptIndex): bool
{
    foreach ($projects as $index => $project) {
        if ($index === $exceptIndex) {
            continue;
        }
        if (project_slug($project) === $slug) {
            return true;
        }
    }

    return false;
}

function admin_page_writeup_slug_exists_except(array $writeups, string $slug, int $exceptIndex): bool
{
    foreach ($writeups as $index => $writeup) {
        if ($index === $exceptIndex) {
            continue;
        }
        $currentSlug = slugify((string) ($writeup['slug'] ?? ''));
        if ($currentSlug === $slug) {
            return true;
        }
    }

    return false;
}

admin_require_secure_transport();
admin_start_session();

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Referrer-Policy: no-referrer');

$adminRoute = admin_dashboard_path();
$currentPage = 'admin';
$pageTitle = 'Dashboard | Portfolio';
$status = trim((string) ($_GET['status'] ?? ''));
$errorMessage = '';

$statusMessages = [
    'login-success' => 'Authenticated successfully.',
    'profile-updated' => 'Profile description updated.',
    'project-added' => 'Project added.',
    'project-updated' => 'Project updated.',
    'writeup-added' => 'Writeup added.',
    'writeup-updated' => 'Writeup updated.',
    'logged-out' => 'Logged out.',
];
$statusMessage = $statusMessages[$status] ?? '';

if (isset($_GET['logout'])) {
    admin_logout();
    admin_page_redirect($adminRoute, 'logged-out');
}

if (!admin_is_authenticated()) {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && (string) ($_POST['action'] ?? '') === 'login') {
        $csrfToken = trim((string) ($_POST['csrf_token'] ?? ''));
        if (!admin_verify_csrf($csrfToken)) {
            $errorMessage = 'Invalid session token. Refresh and try again.';
        } elseif (!admin_password_hash_is_configured()) {
            $errorMessage = 'Admin login is disabled until a valid password hash is configured.';
        } elseif (admin_login_is_locked_out()) {
            $retryAfter = admin_login_retry_after_seconds();
            $errorMessage = 'Too many failed attempts. Try again in about ' . (string) $retryAfter . ' seconds.';
        } else {
            $password = (string) ($_POST['password'] ?? '');
            if (admin_login($password)) {
                admin_page_redirect($adminRoute, 'login-success');
            }
            $errorMessage = 'Invalid password.';
        }
    }

    require_once __DIR__ . '/../app/views/layout-start.php';
    ?>
    <section class="section-block admin-login">
        <h1>Restricted Dashboard</h1>
        <p class="admin-note">This management route is restricted to authenticated access.</p>
        <?php if ($statusMessage !== ''): ?>
            <p class="admin-status"><?= e($statusMessage); ?></p>
        <?php endif; ?>
        <?php if ($errorMessage !== ''): ?>
            <p class="admin-error"><?= e($errorMessage); ?></p>
        <?php endif; ?>
        <?php if (admin_using_default_password()): ?>
            <p class="admin-warning">Admin password hash is not configured. Set a valid hash in `app/data/admin-config.php` or `PORTFOLIO_ADMIN_PASSWORD_HASH`.</p>
        <?php endif; ?>

        <form class="admin-card admin-login-card" method="post" action="<?= e($adminRoute); ?>">
            <input type="hidden" name="action" value="login">
            <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">
            <label class="admin-field">
                <span>Password</span>
                <input class="admin-input" type="password" name="password" required autocomplete="current-password">
            </label>
            <button class="admin-button" type="submit">Sign in</button>
        </form>
    </section>
    <?php
    require_once __DIR__ . '/../app/views/layout-end.php';
    return;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $csrfToken = trim((string) ($_POST['csrf_token'] ?? ''));
    if (!admin_verify_csrf($csrfToken)) {
        $errorMessage = 'Invalid session token. Refresh and try again.';
    } else {
        $action = trim((string) ($_POST['action'] ?? ''));

        if ($action === 'update_profile') {
            $headline = trim((string) ($_POST['headline'] ?? ''));
            $bioLines = admin_page_parse_lines((string) ($_POST['bio'] ?? ''));

            if ($headline === '') {
                $errorMessage = 'Headline cannot be empty.';
            } elseif ($bioLines === []) {
                $errorMessage = 'Add at least one bio paragraph.';
            } else {
                $siteOwner['headline'] = $headline;
                $siteOwner['bio'] = $bioLines;

                if (content_store_save_snapshot($siteOwner, $projects, $writeups)) {
                    admin_page_redirect($adminRoute, 'profile-updated');
                }
                $errorMessage = 'Could not save profile update.';
            }
        } elseif ($action === 'add_project') {
            $name = trim((string) ($_POST['project_name'] ?? ''));
            $slugInput = trim((string) ($_POST['project_slug'] ?? ''));
            $slug = slugify($slugInput !== '' ? $slugInput : $name);
            $date = trim((string) ($_POST['project_date'] ?? ''));
            $articleDate = trim((string) ($_POST['project_article_date'] ?? ''));
            $domain = trim((string) ($_POST['project_domain'] ?? ''));
            $articleMediaImage = trim((string) ($_POST['project_article_media_image'] ?? ''));
            $articleMediaAlt = trim((string) ($_POST['project_article_media_alt'] ?? ''));
            $articleMediaFit = trim((string) ($_POST['project_article_media_fit'] ?? ''));
            if ($articleMediaFit !== 'contain') {
                $articleMediaFit = '';
            }
            $summary = trim((string) ($_POST['project_summary'] ?? ''));
            $articleStory = admin_page_parse_lines((string) ($_POST['project_article_story'] ?? ''));
            $details = admin_page_parse_lines((string) ($_POST['project_details'] ?? ''));
            $stack = admin_page_parse_csv((string) ($_POST['project_stack'] ?? ''));
            $repoUrl = trim((string) ($_POST['project_repo_url'] ?? ''));
            $repoLabel = trim((string) ($_POST['project_repo_label'] ?? ''));
            $liveUrl = trim((string) ($_POST['project_live_url'] ?? ''));

            if ($name === '') {
                $errorMessage = 'Project name is required.';
            } elseif (admin_page_project_slug_exists($projects, $slug)) {
                $errorMessage = 'Project slug already exists. Choose a different slug.';
            } else {
                $projects[] = [
                    'slug' => $slug,
                    'name' => $name,
                    'date' => $date,
                    'article_date' => $articleDate,
                    'domain' => $domain,
                    'article_media_image' => $articleMediaImage,
                    'article_media_alt' => $articleMediaAlt,
                    'article_media_fit' => $articleMediaFit,
                    'summary' => $summary,
                    'article_story' => $articleStory,
                    'details' => $details,
                    'stack' => $stack,
                    'repo_url' => $repoUrl,
                    'repo_label' => $repoLabel,
                    'live_url' => $liveUrl,
                ];

                if (content_store_save_snapshot($siteOwner, $projects, $writeups)) {
                    admin_page_redirect($adminRoute, 'project-added');
                }
                $errorMessage = 'Could not save new project.';
            }
        } elseif ($action === 'update_project') {
            $originalSlug = slugify(trim((string) ($_POST['project_original_slug'] ?? '')));
            $projectIndex = admin_page_find_project_index($projects, $originalSlug);
            $name = trim((string) ($_POST['project_name'] ?? ''));
            $slugInput = trim((string) ($_POST['project_slug'] ?? ''));
            $slug = slugify($slugInput !== '' ? $slugInput : $name);
            $date = trim((string) ($_POST['project_date'] ?? ''));
            $articleDate = trim((string) ($_POST['project_article_date'] ?? ''));
            $domain = trim((string) ($_POST['project_domain'] ?? ''));
            $articleMediaImage = trim((string) ($_POST['project_article_media_image'] ?? ''));
            $articleMediaAlt = trim((string) ($_POST['project_article_media_alt'] ?? ''));
            $existingArticleMediaFit = is_int($projectIndex)
                ? trim((string) ($projects[$projectIndex]['article_media_fit'] ?? ''))
                : '';
            $articleMediaFit = trim((string) ($_POST['project_article_media_fit'] ?? $existingArticleMediaFit));
            if ($articleMediaFit !== 'contain') {
                $articleMediaFit = '';
            }
            $summary = trim((string) ($_POST['project_summary'] ?? ''));
            $articleStory = admin_page_parse_lines((string) ($_POST['project_article_story'] ?? ''));
            $details = admin_page_parse_lines((string) ($_POST['project_details'] ?? ''));
            $stack = admin_page_parse_csv((string) ($_POST['project_stack'] ?? ''));
            $repoUrl = trim((string) ($_POST['project_repo_url'] ?? ''));
            $repoLabel = trim((string) ($_POST['project_repo_label'] ?? ''));
            $liveUrl = trim((string) ($_POST['project_live_url'] ?? ''));

            if (!is_int($projectIndex)) {
                $errorMessage = 'Project not found for update.';
            } elseif ($name === '') {
                $errorMessage = 'Project name is required.';
            } elseif (admin_page_project_slug_exists_except($projects, $slug, $projectIndex)) {
                $errorMessage = 'Project slug already exists. Choose a different slug.';
            } else {
                $projects[$projectIndex] = [
                    'slug' => $slug,
                    'name' => $name,
                    'date' => $date,
                    'article_date' => $articleDate,
                    'domain' => $domain,
                    'article_media_image' => $articleMediaImage,
                    'article_media_alt' => $articleMediaAlt,
                    'article_media_fit' => $articleMediaFit,
                    'summary' => $summary,
                    'article_story' => $articleStory,
                    'details' => $details,
                    'stack' => $stack,
                    'repo_url' => $repoUrl,
                    'repo_label' => $repoLabel,
                    'live_url' => $liveUrl,
                ];

                if (content_store_save_snapshot($siteOwner, $projects, $writeups)) {
                    admin_page_redirect($adminRoute, 'project-updated');
                }
                $errorMessage = 'Could not save project update.';
            }
        } elseif ($action === 'add_writeup') {
            $title = trim((string) ($_POST['writeup_title'] ?? ''));
            $slugInput = trim((string) ($_POST['writeup_slug'] ?? ''));
            $slug = slugify($slugInput !== '' ? $slugInput : $title);
            $date = trim((string) ($_POST['writeup_date'] ?? ''));
            $summary = trim((string) ($_POST['writeup_summary'] ?? ''));
            $tags = admin_page_parse_csv((string) ($_POST['writeup_tags'] ?? ''));
            $keyPoints = admin_page_parse_lines((string) ($_POST['writeup_key_points'] ?? ''));

            if ($title === '') {
                $errorMessage = 'Writeup title is required.';
            } elseif (admin_page_writeup_slug_exists($writeups, $slug)) {
                $errorMessage = 'Writeup slug already exists. Choose a different slug.';
            } else {
                $writeups[] = [
                    'slug' => $slug,
                    'date' => $date,
                    'title' => $title,
                    'tags' => $tags,
                    'summary' => $summary,
                    'key_points' => $keyPoints,
                ];

                if (content_store_save_snapshot($siteOwner, $projects, $writeups)) {
                    admin_page_redirect($adminRoute, 'writeup-added');
                }
                $errorMessage = 'Could not save new writeup.';
            }
        } elseif ($action === 'update_writeup') {
            $originalSlug = slugify(trim((string) ($_POST['writeup_original_slug'] ?? '')));
            $writeupIndex = admin_page_find_writeup_index($writeups, $originalSlug);
            $title = trim((string) ($_POST['writeup_title'] ?? ''));
            $slugInput = trim((string) ($_POST['writeup_slug'] ?? ''));
            $slug = slugify($slugInput !== '' ? $slugInput : $title);
            $date = trim((string) ($_POST['writeup_date'] ?? ''));
            $summary = trim((string) ($_POST['writeup_summary'] ?? ''));
            $tags = admin_page_parse_csv((string) ($_POST['writeup_tags'] ?? ''));
            $keyPoints = admin_page_parse_lines((string) ($_POST['writeup_key_points'] ?? ''));

            if (!is_int($writeupIndex)) {
                $errorMessage = 'Writeup not found for update.';
            } elseif ($title === '') {
                $errorMessage = 'Writeup title is required.';
            } elseif (admin_page_writeup_slug_exists_except($writeups, $slug, $writeupIndex)) {
                $errorMessage = 'Writeup slug already exists. Choose a different slug.';
            } else {
                $writeups[$writeupIndex] = [
                    'slug' => $slug,
                    'date' => $date,
                    'title' => $title,
                    'tags' => $tags,
                    'summary' => $summary,
                    'key_points' => $keyPoints,
                ];

                if (content_store_save_snapshot($siteOwner, $projects, $writeups)) {
                    admin_page_redirect($adminRoute, 'writeup-updated');
                }
                $errorMessage = 'Could not save writeup update.';
            }
        }
    }
}

$profileBioText = implode(PHP_EOL, is_array($siteOwner['bio'] ?? null) ? $siteOwner['bio'] : []);

require_once __DIR__ . '/../app/views/layout-start.php';
?>
<section class="section-block admin-panel">
    <h1>Content Dashboard</h1>
    <p class="admin-note">Use this hidden panel to update profile text and publish new projects or writeups.</p>
    <p class="detail-meta">Route: <code><?= e($adminRoute); ?></code> | <a href="<?= e($adminRoute); ?>?logout=1">Log out</a></p>

    <?php if ($statusMessage !== ''): ?>
        <p class="admin-status"><?= e($statusMessage); ?></p>
    <?php endif; ?>
    <?php if ($errorMessage !== ''): ?>
        <p class="admin-error"><?= e($errorMessage); ?></p>
    <?php endif; ?>
    <?php if (admin_using_default_password()): ?>
        <p class="admin-warning">Admin password hash is not configured. Set a valid hash in `app/data/admin-config.php` or `PORTFOLIO_ADMIN_PASSWORD_HASH`.</p>
    <?php endif; ?>

    <div class="admin-grid">
        <form class="admin-card" method="post" action="<?= e($adminRoute); ?>">
            <h2>Profile Description</h2>
            <input type="hidden" name="action" value="update_profile">
            <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">

            <label class="admin-field">
                <span>Headline</span>
                <input class="admin-input" type="text" name="headline" required value="<?= e((string) ($siteOwner['headline'] ?? '')); ?>">
            </label>
            <label class="admin-field">
                <span>Bio paragraphs (one per line)</span>
                <textarea class="admin-textarea" name="bio" rows="8" required><?= e($profileBioText); ?></textarea>
            </label>
            <button class="admin-button" type="submit">Save Profile</button>
        </form>

        <form class="admin-card" method="post" action="<?= e($adminRoute); ?>">
            <h2>Add Project</h2>
            <input type="hidden" name="action" value="add_project">
            <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">

            <label class="admin-field">
                <span>Project name</span>
                <input class="admin-input" type="text" name="project_name" required>
            </label>
            <label class="admin-field">
                <span>Slug (optional)</span>
                <input class="admin-input" type="text" name="project_slug" placeholder="my-project-slug">
            </label>
            <label class="admin-field">
                <span>Date</span>
                <input class="admin-input" type="text" name="project_date" placeholder="March, 2026">
            </label>
            <label class="admin-field">
                <span>Article date (optional)</span>
                <input class="admin-input" type="text" name="project_article_date" placeholder="Mar 10, 2026">
            </label>
            <label class="admin-field">
                <span>Domain</span>
                <input class="admin-input" type="text" name="project_domain" placeholder="Cybersecurity Project">
            </label>
            <label class="admin-field">
                <span>Article media image URL (optional)</span>
                <input class="admin-input" type="text" name="project_article_media_image" placeholder="/assets/images/project-preview.png">
            </label>
            <label class="admin-field">
                <span>Article media alt text (optional)</span>
                <input class="admin-input" type="text" name="project_article_media_alt" placeholder="Project preview">
            </label>
            <label class="admin-field">
                <span>Article media fit (optional: contain)</span>
                <input class="admin-input" type="text" name="project_article_media_fit" placeholder="contain">
            </label>
            <label class="admin-field">
                <span>Summary</span>
                <textarea class="admin-textarea" name="project_summary" rows="3"></textarea>
            </label>
            <label class="admin-field">
                <span>Article story (one paragraph per line)</span>
                <textarea class="admin-textarea" name="project_article_story" rows="5"></textarea>
            </label>
            <label class="admin-field">
                <span>Details (one per line)</span>
                <textarea class="admin-textarea" name="project_details" rows="4"></textarea>
            </label>
            <label class="admin-field">
                <span>Stack (comma-separated)</span>
                <input class="admin-input" type="text" name="project_stack" placeholder="PHP, MySQL, JavaScript">
            </label>
            <label class="admin-field">
                <span>Repo URL</span>
                <input class="admin-input" type="url" name="project_repo_url" placeholder="https://github.com/...">
            </label>
            <label class="admin-field">
                <span>Repo label</span>
                <input class="admin-input" type="text" name="project_repo_label" placeholder="alexm017/repo-name">
            </label>
            <label class="admin-field">
                <span>Live URL (optional)</span>
                <input class="admin-input" type="url" name="project_live_url" placeholder="https://...">
            </label>
            <button class="admin-button" type="submit">Add Project</button>
        </form>

        <form class="admin-card" method="post" action="<?= e($adminRoute); ?>">
            <h2>Add Writeup</h2>
            <input type="hidden" name="action" value="add_writeup">
            <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">

            <label class="admin-field">
                <span>Writeup title</span>
                <input class="admin-input" type="text" name="writeup_title" required>
            </label>
            <label class="admin-field">
                <span>Slug (optional)</span>
                <input class="admin-input" type="text" name="writeup_slug" placeholder="my-writeup-slug">
            </label>
            <label class="admin-field">
                <span>Date</span>
                <input class="admin-input" type="text" name="writeup_date" placeholder="March, 2026">
            </label>
            <label class="admin-field">
                <span>Tags (comma-separated)</span>
                <input class="admin-input" type="text" name="writeup_tags" placeholder="Web, SSRF, Cloud">
            </label>
            <label class="admin-field">
                <span>Summary</span>
                <textarea class="admin-textarea" name="writeup_summary" rows="3"></textarea>
            </label>
            <label class="admin-field">
                <span>Key points (one per line)</span>
                <textarea class="admin-textarea" name="writeup_key_points" rows="5"></textarea>
            </label>
            <button class="admin-button" type="submit">Add Writeup</button>
        </form>

        <div class="admin-card admin-card-full">
            <h2>Edit Existing Projects (<?= e((string) count($projects)); ?>)</h2>
            <?php foreach ($projects as $project): ?>
                <?php
                $projectEditSlug = project_slug($project);
                $projectEditStory = implode(PHP_EOL, is_array($project['article_story'] ?? null) ? $project['article_story'] : []);
                $projectEditDetails = implode(PHP_EOL, is_array($project['details'] ?? null) ? $project['details'] : []);
                $projectEditStack = implode(', ', is_array($project['stack'] ?? null) ? $project['stack'] : []);
                ?>
                <details class="admin-details">
                    <summary>
                        <span><?= e((string) ($project['name'] ?? 'Untitled project')); ?></span>
                        <span><?= e((string) ($project['date'] ?? '')); ?></span>
                    </summary>
                    <form class="admin-edit-form" method="post" action="<?= e($adminRoute); ?>">
                        <input type="hidden" name="action" value="update_project">
                        <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">
                        <input type="hidden" name="project_original_slug" value="<?= e($projectEditSlug); ?>">

                        <label class="admin-field">
                            <span>Project name</span>
                            <input class="admin-input" type="text" name="project_name" required value="<?= e((string) ($project['name'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Slug</span>
                            <input class="admin-input" type="text" name="project_slug" value="<?= e($projectEditSlug); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Date</span>
                            <input class="admin-input" type="text" name="project_date" value="<?= e((string) ($project['date'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Article date</span>
                            <input class="admin-input" type="text" name="project_article_date" value="<?= e((string) ($project['article_date'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Domain</span>
                            <input class="admin-input" type="text" name="project_domain" value="<?= e((string) ($project['domain'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Article media image URL</span>
                            <input class="admin-input" type="text" name="project_article_media_image" value="<?= e((string) ($project['article_media_image'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Article media alt text</span>
                            <input class="admin-input" type="text" name="project_article_media_alt" value="<?= e((string) ($project['article_media_alt'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Article media fit</span>
                            <input class="admin-input" type="text" name="project_article_media_fit" value="<?= e((string) ($project['article_media_fit'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Summary</span>
                            <textarea class="admin-textarea" name="project_summary" rows="3"><?= e((string) ($project['summary'] ?? '')); ?></textarea>
                        </label>
                        <label class="admin-field">
                            <span>Article story (one paragraph per line)</span>
                            <textarea class="admin-textarea" name="project_article_story" rows="5"><?= e($projectEditStory); ?></textarea>
                        </label>
                        <label class="admin-field">
                            <span>Details (one per line)</span>
                            <textarea class="admin-textarea" name="project_details" rows="4"><?= e($projectEditDetails); ?></textarea>
                        </label>
                        <label class="admin-field">
                            <span>Stack (comma-separated)</span>
                            <input class="admin-input" type="text" name="project_stack" value="<?= e($projectEditStack); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Repo URL</span>
                            <input class="admin-input" type="url" name="project_repo_url" value="<?= e((string) ($project['repo_url'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Repo label</span>
                            <input class="admin-input" type="text" name="project_repo_label" value="<?= e((string) ($project['repo_label'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Live URL</span>
                            <input class="admin-input" type="url" name="project_live_url" value="<?= e((string) ($project['live_url'] ?? '')); ?>">
                        </label>
                        <button class="admin-button" type="submit">Save Project Changes</button>
                    </form>
                </details>
            <?php endforeach; ?>
        </div>

        <div class="admin-card admin-card-full">
            <h2>Edit Existing Writeups (<?= e((string) count($writeups)); ?>)</h2>
            <?php foreach ($writeups as $writeup): ?>
                <?php
                $writeupEditSlug = trim((string) ($writeup['slug'] ?? ''));
                if ($writeupEditSlug === '') {
                    $writeupEditSlug = slugify((string) ($writeup['title'] ?? 'writeup'));
                }
                $writeupEditTags = implode(', ', is_array($writeup['tags'] ?? null) ? $writeup['tags'] : []);
                $writeupEditKeyPoints = implode(PHP_EOL, is_array($writeup['key_points'] ?? null) ? $writeup['key_points'] : []);
                ?>
                <details class="admin-details">
                    <summary>
                        <span><?= e((string) ($writeup['title'] ?? 'Untitled writeup')); ?></span>
                        <span><?= e((string) ($writeup['date'] ?? '')); ?></span>
                    </summary>
                    <form class="admin-edit-form" method="post" action="<?= e($adminRoute); ?>">
                        <input type="hidden" name="action" value="update_writeup">
                        <input type="hidden" name="csrf_token" value="<?= e(admin_csrf_token()); ?>">
                        <input type="hidden" name="writeup_original_slug" value="<?= e($writeupEditSlug); ?>">

                        <label class="admin-field">
                            <span>Writeup title</span>
                            <input class="admin-input" type="text" name="writeup_title" required value="<?= e((string) ($writeup['title'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Slug</span>
                            <input class="admin-input" type="text" name="writeup_slug" value="<?= e($writeupEditSlug); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Date</span>
                            <input class="admin-input" type="text" name="writeup_date" value="<?= e((string) ($writeup['date'] ?? '')); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Tags (comma-separated)</span>
                            <input class="admin-input" type="text" name="writeup_tags" value="<?= e($writeupEditTags); ?>">
                        </label>
                        <label class="admin-field">
                            <span>Summary</span>
                            <textarea class="admin-textarea" name="writeup_summary" rows="3"><?= e((string) ($writeup['summary'] ?? '')); ?></textarea>
                        </label>
                        <label class="admin-field">
                            <span>Key points (one per line)</span>
                            <textarea class="admin-textarea" name="writeup_key_points" rows="5"><?= e($writeupEditKeyPoints); ?></textarea>
                        </label>
                        <button class="admin-button" type="submit">Save Writeup Changes</button>
                    </form>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
