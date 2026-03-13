<?php
declare(strict_types=1);

require_once __DIR__ . '/../data/site-data.php';

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function owner_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim($name));
    if ($parts === false) {
        return 'A';
    }

    $letters = '';
    foreach ($parts as $part) {
        if ($part === '' || $part[0] === '(') {
            continue;
        }
        $letters .= strtoupper($part[0]);
        if (strlen($letters) >= 2) {
            break;
        }
    }

    return $letters !== '' ? $letters : 'A';
}

function page_title(string $sectionTitle): string
{
    return $sectionTitle . ' | Cybersecurity Portfolio';
}

function nav_class(string $itemKey, string $currentPage): string
{
    return $itemKey === $currentPage ? 'active' : '';
}

function find_writeup_by_slug(array $writeups, string $slug): ?array
{
    foreach ($writeups as $writeup) {
        if (($writeup['slug'] ?? '') === $slug) {
            return $writeup;
        }
    }

    return null;
}

function comma_list(array $items): string
{
    return implode(', ', $items);
}

function link_certifications(string $text, array $certificationLinks): string
{
    $escapedText = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    if ($escapedText === '' || $certificationLinks === []) {
        return $escapedText;
    }

    $linkMap = [];
    foreach ($certificationLinks as $cert) {
        $name = trim((string) ($cert['name'] ?? ''));
        $url = trim((string) ($cert['url'] ?? ''));
        if ($name === '' || $url === '') {
            continue;
        }
        $linkMap[$name] = $url;
    }

    if ($linkMap === []) {
        return $escapedText;
    }

    $names = array_keys($linkMap);
    usort($names, static fn (string $a, string $b): int => strlen($b) <=> strlen($a));
    $pattern = '/(?<![A-Za-z0-9])(' . implode('|', array_map(static fn (string $name): string => preg_quote($name, '/'), $names)) . ')(?![A-Za-z0-9])/';

    return preg_replace_callback(
        $pattern,
        static function (array $matches) use ($linkMap): string {
            $name = $matches[1];
            $href = htmlspecialchars($linkMap[$name], ENT_QUOTES, 'UTF-8');
            $label = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');

            return '<a class="cert-inline" href="' . $href . '" target="_blank" rel="noopener noreferrer">' . $label . '</a>';
        },
        $escapedText
    ) ?? $escapedText;
}
