<?= $this->extend('layout/page_layout') ?>

<?= $this->section('content') ?>

<!-- ── Page Heading ─────────────────────────────────────── -->
<section class="heading-page header-text" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6><?= esc($about['subtitle'] ?? 'Who We Are') ?></h6>
                <h2><?= esc($about['title'] ?? 'About Us') ?></h2>
            </div>
        </div>
    </div>
</section>

<!-- ── About Content ────────────────────────────────────── -->
<section class="about-page section" id="about">
    <div class="container">
        <div class="row">

            <!-- Text content -->
            <div class="col-lg-8 offset-lg-2">
                <div class="about-content">
                    <?= $about['content'] ?? '' /* HTML dari DB, pastikan sudah di-sanitize saat save */ ?>
                </div>
            </div>

        </div>
    </div>
</section>

<?= $this->endSection() ?>