<?php

$heroEyebrow = $heroEyebrow ?? 'DESA KEDUNGKUMPUL';
$heroTitle = $heroTitle ?? 'Desa Kedungkumpul';
$heroDescription = $heroDescription ?? '';
$heroImage = $heroImage ?? 'assets/img/hero/hero-berita.jpg';

?>

<section
    class="inner-hero"
    style="--hero-image: url('<?= e($basePath . $heroImage) ?>');"
>

    <div class="inner-hero-bg"></div>

    <div class="inner-hero-overlay"></div>

    <div class="container inner-hero-content">

        <p class="inner-hero-eyebrow">
            <?= e($heroEyebrow) ?>
        </p>

        <h1>
            <?= e($heroTitle) ?>
        </h1>

        <?php if (!empty($heroDescription)): ?>

            <p class="inner-hero-description">
                <?= e($heroDescription) ?>
            </p>

        <?php endif; ?>

    </div>

</section>