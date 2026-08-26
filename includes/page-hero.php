<?php
$heroKey = $heroKey ?? '';
$heroLabel = $heroLabel ?? 'Desa Kedungkumpul';
$heroTitle = $heroTitle ?? 'Desa Kedungkumpul';
$heroDescription = $heroDescription ?? '';

$heroBackground = $heroKey !== ''
    ? page_hero_image($conn, $heroKey)
    : null;
?>

<section class="page-hero page-hero-image">
    <?php if ($heroBackground): ?>
        <div
            class="page-hero-background"
            style="background-image:url('<?= e($basePath . $heroBackground) ?>')"
            aria-hidden="true"
        ></div>
    <?php endif; ?>

    <div class="page-hero-shade" aria-hidden="true"></div>

    <div class="container page-hero-copy reveal">
        <p class="eyebrow"><?= e($heroLabel) ?></p>
        <h1><?= e($heroTitle) ?></h1>

        <?php if (trim((string)$heroDescription) !== ''): ?>
            <p><?= e($heroDescription) ?></p>
        <?php endif; ?>
    </div>
</section>
