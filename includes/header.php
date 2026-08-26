<?php
require_once __DIR__ . '/../config/functions.php';

if (!isset($pageTitle)) $pageTitle = 'Desa Kedungkumpul';
if (!isset($activePage)) $activePage = '';
if (!isset($basePath)) $basePath = '';

$siteSettings = get_site_settings($conn);

$seoDescription = trim((string)($pageDescription ?? ($siteSettings['seo_description'] ?? '')));
if ($seoDescription === '') {
    $seoDescription = 'Website resmi ' . ($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') . '.';
}

$siteUrl = rtrim((string)($siteSettings['website_url'] ?? ''), '/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description" content="<?= e($seoDescription) ?>">
    <meta name="robots" content="index,follow">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($pageTitle) ?> | <?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?>">
    <meta property="og:description" content="<?= e($seoDescription) ?>">
    <meta property="og:site_name" content="<?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?>">

    <?php if ($siteUrl !== ''): ?>
        <meta property="og:url" content="<?= e($siteUrl) ?>">
    <?php endif; ?>

    <title><?= e($pageTitle) ?> | <?= e($siteSettings['nama_desa'] ?? 'Desa Kedungkumpul') ?></title>

    <?php $styleVersion = @filemtime(__DIR__ . '/../assets/css/style.css') ?: time(); ?>
    <link rel="stylesheet" href="<?= $basePath ?>assets/css/style.css?v=<?= (int)$styleVersion ?>">
</head>
<body>
<?php include __DIR__ . '/navbar.php'; ?>
