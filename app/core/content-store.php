<?php
declare(strict_types=1);

function content_store_path(): string
{
    return __DIR__ . '/../data/content-store.json';
}

function content_store_read(): ?array
{
    $path = content_store_path();
    if (!is_file($path)) {
        return null;
    }

    $raw = file_get_contents($path);
    if (!is_string($raw) || trim($raw) === '') {
        return null;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return null;
    }

    return $decoded;
}

function content_store_slugify(string $value, string $fallback): string
{
    $value = strtolower(trim($value));
    $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
    $value = trim($value, '-');

    return $value !== '' ? $value : $fallback;
}

function content_store_string_list(array $values): array
{
    $clean = [];
    foreach ($values as $value) {
        $item = trim((string) $value);
        if ($item !== '') {
            $clean[] = $item;
        }
    }

    return $clean;
}

function content_store_normalize_project(array $project): array
{
    $name = trim((string) ($project['name'] ?? ''));
    if ($name === '') {
        return [];
    }

    $slug = content_store_slugify((string) ($project['slug'] ?? $name), 'project');
    $date = trim((string) ($project['date'] ?? ''));
    $articleDate = trim((string) ($project['article_date'] ?? ''));
    $domain = trim((string) ($project['domain'] ?? ''));
    $articleMediaImage = trim((string) ($project['article_media_image'] ?? ''));
    $articleMediaAlt = trim((string) ($project['article_media_alt'] ?? ''));
    $articleMediaFit = trim((string) ($project['article_media_fit'] ?? ''));
    if ($articleMediaFit !== 'contain') {
        $articleMediaFit = '';
    }
    $summary = trim((string) ($project['summary'] ?? ''));
    $articleStory = content_store_string_list(is_array($project['article_story'] ?? null) ? $project['article_story'] : []);
    $details = content_store_string_list(is_array($project['details'] ?? null) ? $project['details'] : []);
    $stack = content_store_string_list(is_array($project['stack'] ?? null) ? $project['stack'] : []);
    $repoUrl = trim((string) ($project['repo_url'] ?? ''));
    $repoLabel = trim((string) ($project['repo_label'] ?? ''));
    $liveUrl = trim((string) ($project['live_url'] ?? ''));

    $normalized = [
        'slug' => $slug,
        'name' => $name,
    ];

    if ($date !== '') {
        $normalized['date'] = $date;
    }
    if ($articleDate !== '') {
        $normalized['article_date'] = $articleDate;
    }
    if ($domain !== '') {
        $normalized['domain'] = $domain;
    }
    if ($articleMediaImage !== '') {
        $normalized['article_media_image'] = $articleMediaImage;
    }
    if ($articleMediaAlt !== '') {
        $normalized['article_media_alt'] = $articleMediaAlt;
    }
    if ($articleMediaFit !== '') {
        $normalized['article_media_fit'] = $articleMediaFit;
    }
    if ($summary !== '') {
        $normalized['summary'] = $summary;
    }
    if ($articleStory !== []) {
        $normalized['article_story'] = $articleStory;
    }
    if ($details !== []) {
        $normalized['details'] = $details;
    }
    if ($stack !== []) {
        $normalized['stack'] = $stack;
    }
    if ($repoUrl !== '') {
        $normalized['repo_url'] = $repoUrl;
    }
    if ($repoLabel !== '') {
        $normalized['repo_label'] = $repoLabel;
    }
    if ($liveUrl !== '') {
        $normalized['live_url'] = $liveUrl;
    }

    return $normalized;
}

function content_store_normalize_writeup(array $writeup): array
{
    $title = trim((string) ($writeup['title'] ?? ''));
    if ($title === '') {
        return [];
    }

    $slug = content_store_slugify((string) ($writeup['slug'] ?? $title), 'writeup');
    $date = trim((string) ($writeup['date'] ?? ''));
    $summary = trim((string) ($writeup['summary'] ?? ''));
    $tags = content_store_string_list(is_array($writeup['tags'] ?? null) ? $writeup['tags'] : []);
    $keyPoints = content_store_string_list(is_array($writeup['key_points'] ?? null) ? $writeup['key_points'] : []);

    $normalized = [
        'slug' => $slug,
        'title' => $title,
    ];

    if ($date !== '') {
        $normalized['date'] = $date;
    }
    if ($summary !== '') {
        $normalized['summary'] = $summary;
    }
    if ($tags !== []) {
        $normalized['tags'] = $tags;
    }
    if ($keyPoints !== []) {
        $normalized['key_points'] = $keyPoints;
    }

    return $normalized;
}

function content_store_apply(array $siteOwner, array $projects, array $writeups): array
{
    $store = content_store_read();
    if ($store === null) {
        return [$siteOwner, $projects, $writeups];
    }

    $ownerOverrides = is_array($store['siteOwner'] ?? null) ? $store['siteOwner'] : [];
    if (isset($ownerOverrides['headline'])) {
        $siteOwner['headline'] = trim((string) $ownerOverrides['headline']);
    }
    if (isset($ownerOverrides['bio']) && is_array($ownerOverrides['bio'])) {
        $siteOwner['bio'] = content_store_string_list($ownerOverrides['bio']);
    }

    if (isset($store['projects']) && is_array($store['projects'])) {
        $normalizedProjects = [];
        foreach ($store['projects'] as $project) {
            if (!is_array($project)) {
                continue;
            }
            $normalized = content_store_normalize_project($project);
            if ($normalized !== []) {
                $normalizedProjects[] = $normalized;
            }
        }
        $projects = $normalizedProjects;
    }

    if (isset($store['writeups']) && is_array($store['writeups'])) {
        $normalizedWriteups = [];
        foreach ($store['writeups'] as $writeup) {
            if (!is_array($writeup)) {
                continue;
            }
            $normalized = content_store_normalize_writeup($writeup);
            if ($normalized !== []) {
                $normalizedWriteups[] = $normalized;
            }
        }
        $writeups = $normalizedWriteups;
    }

    return [$siteOwner, $projects, $writeups];
}

function content_store_snapshot(array $siteOwner, array $projects, array $writeups): array
{
    $normalizedProjects = [];
    foreach ($projects as $project) {
        if (!is_array($project)) {
            continue;
        }
        $normalized = content_store_normalize_project($project);
        if ($normalized !== []) {
            $normalizedProjects[] = $normalized;
        }
    }

    $normalizedWriteups = [];
    foreach ($writeups as $writeup) {
        if (!is_array($writeup)) {
            continue;
        }
        $normalized = content_store_normalize_writeup($writeup);
        if ($normalized !== []) {
            $normalizedWriteups[] = $normalized;
        }
    }

    return [
        'siteOwner' => [
            'headline' => trim((string) ($siteOwner['headline'] ?? '')),
            'bio' => content_store_string_list(is_array($siteOwner['bio'] ?? null) ? $siteOwner['bio'] : []),
        ],
        'projects' => $normalizedProjects,
        'writeups' => $normalizedWriteups,
    ];
}

function content_store_save_snapshot(array $siteOwner, array $projects, array $writeups): bool
{
    $payload = content_store_snapshot($siteOwner, $projects, $writeups);
    $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if (!is_string($json)) {
        return false;
    }

    $path = content_store_path();
    $dir = dirname($path);
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return false;
    }

    return file_put_contents($path, $json . PHP_EOL, LOCK_EX) !== false;
}
