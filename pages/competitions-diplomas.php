<?php
declare(strict_types=1);

function diploma_pdf_preview_tool_available(): bool
{
    static $isAvailable = null;
    if ($isAvailable !== null) {
        return $isAvailable;
    }

    exec('command -v pdftoppm >/dev/null 2>&1', $output, $exitCode);
    $isAvailable = $exitCode === 0;

    return $isAvailable;
}

function diploma_pdf_preview_image(string $relativePdfPath): string
{
    $relativePdfPath = ltrim(trim($relativePdfPath), '/');
    if ($relativePdfPath === '') {
        return '';
    }

    $projectRoot = dirname(__DIR__);
    $pdfPath = $projectRoot . '/' . $relativePdfPath;
    if (!is_file($pdfPath)) {
        return '';
    }

    $previewDirRelative = 'assets/diplomas/previews';
    $previewDirPath = $projectRoot . '/' . $previewDirRelative;
    if (!is_dir($previewDirPath) && !mkdir($previewDirPath, 0755, true) && !is_dir($previewDirPath)) {
        return '';
    }

    $safeName = preg_replace('/[^a-z0-9]+/i', '-', pathinfo($relativePdfPath, PATHINFO_FILENAME)) ?? '';
    $safeName = strtolower(trim($safeName, '-'));
    if ($safeName === '') {
        $safeName = 'diploma';
    }

    $previewFile = $safeName . '-' . substr(sha1($relativePdfPath), 0, 10) . '.png';
    $previewRelativePath = $previewDirRelative . '/' . $previewFile;
    $previewPath = $projectRoot . '/' . $previewRelativePath;

    if (is_file($previewPath) && filemtime($previewPath) >= filemtime($pdfPath)) {
        return $previewRelativePath;
    }

    if (!diploma_pdf_preview_tool_available()) {
        return is_file($previewPath) ? $previewRelativePath : '';
    }

    $tmpPrefix = $previewDirPath . '/tmp-' . uniqid('diploma-', true);
    $tmpPngPath = $tmpPrefix . '.png';
    $command = 'pdftoppm -png -f 1 -singlefile -scale-to-x 1600 -scale-to-y -1 '
        . escapeshellarg($pdfPath) . ' '
        . escapeshellarg($tmpPrefix) . ' 2>/dev/null';
    exec($command, $output, $exitCode);

    if ($exitCode !== 0 || !is_file($tmpPngPath)) {
        @unlink($tmpPngPath);
        return is_file($previewPath) ? $previewRelativePath : '';
    }

    if (!@rename($tmpPngPath, $previewPath)) {
        if (!@copy($tmpPngPath, $previewPath)) {
            @unlink($tmpPngPath);
            return is_file($previewPath) ? $previewRelativePath : '';
        }
        @unlink($tmpPngPath);
    }

    return is_file($previewPath) ? $previewRelativePath : '';
}

$currentPage = 'competitions-diplomas';
$pageTitle = 'Competition Diplomas | Portfolio';
require_once __DIR__ . '/../app/views/layout-start.php';
$projectRoot = dirname(__DIR__);
?>
<section class="section-block">
    <h1>Competition Diplomas</h1>
    <p>Each competition from the Achievements timeline is listed below.</p>
    <div class="diplomas-grid">
        <?php foreach ($competitionDiplomas as $item): ?>
            <?php
            $proofUrl = trim((string) ($item['proof_url'] ?? ''));
            $diplomaImage = trim((string) ($item['diploma_image'] ?? ''));
            $diplomaPdf = trim((string) ($item['diploma_pdf'] ?? ''));
            $diplomaRotation = strtolower(trim((string) ($item['diploma_rotation'] ?? '')));
            $hasDiplomaImage = $diplomaImage !== '' && is_file($projectRoot . '/' . $diplomaImage);
            $hasDiplomaPdf = $diplomaPdf !== '' && is_file($projectRoot . '/' . $diplomaPdf);
            $pdfPreviewImage = $hasDiplomaPdf ? diploma_pdf_preview_image($diplomaPdf) : '';
            $hasPdfPreviewImage = $pdfPreviewImage !== '' && is_file($projectRoot . '/' . $pdfPreviewImage);
            $cardImage = $hasDiplomaImage
                ? $diplomaImage
                : ($hasPdfPreviewImage ? $pdfPreviewImage : 'assets/diplomas/placeholder-diploma.svg');
            $cardTarget = $hasDiplomaPdf ? $diplomaPdf : ($proofUrl !== '' ? $proofUrl : '#');
            $openInNewTab = !$hasDiplomaPdf;
            $cardImageClass = 'diploma-card-media';
            if ($hasDiplomaImage || $hasPdfPreviewImage) {
                $cardImageClass .= ' diploma-pdf-preview-image';
            }
            if ($hasPdfPreviewImage) {
                if ($diplomaRotation === 'ccw') {
                    $cardImageClass .= ' diploma-pdf-preview-ccw';
                }
            }
            ?>
            <article class="diploma-item">
                <h2 class="diploma-title"><?= e((string) ($item['competition'] ?? '')); ?></h2>
                <p class="diploma-meta"><?= e((string) ($item['year'] ?? '')); ?> / <?= e((string) ($item['result'] ?? '')); ?></p>
                <a class="diploma-card" href="<?= e($cardTarget); ?>"<?= $openInNewTab ? ' target="_blank" rel="noopener noreferrer"' : ''; ?><?= $hasDiplomaPdf ? ' download' : ''; ?> aria-label="Open diploma for <?= e((string) ($item['competition'] ?? 'competition')); ?>">
                    <img class="<?= e($cardImageClass); ?>" src="<?= e($cardImage); ?>" alt="<?= e((string) ($item['competition'] ?? 'Competition diploma')); ?> diploma image" loading="lazy">
                    <span class="diploma-overlay" aria-hidden="true">
                        <svg class="diploma-overlay-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 -960 960 960">
                            <path d="M480-320 280-520l56-58 104 104v-326h80v326l104-104 56 58-200 200ZM240-160q-33 0-56.5-23.5T160-240v-120h80v120h480v-120h80v120q0 33-23.5 56.5T720-160H240Z"/>
                        </svg>
                        <span>Save as PDF</span>
                    </span>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
</section>
<?php require_once __DIR__ . '/../app/views/layout-end.php'; ?>
