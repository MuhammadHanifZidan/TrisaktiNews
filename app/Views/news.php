<?= $this->extend('layout/post_layout') ?>

<?= $this->section('content') ?>

<!-- 1. HERO MASUK DI SINI -->
<section class="section main-banner" id="top">
 
    <!-- VIDEO BACKGROUND (dinamis) -->
    <div id="bg-video-wrapper">
    <iframe id="bg-video" 
        src="https://www.youtube.com/embed/5OVNGs66fQ0?autoplay=1&mute=1&loop=1&playlist=5OVNGs66fQ0&controls=0&showinfo=0&rel=0&modestbranding=1" 
        frameborder="0" 
        allow="autoplay; encrypted-media">
    </iframe>
</div>
 
    <!-- OVERLAY -->
    <div class="video-overlay header-text">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
 
                    <div class="caption">
                        <h6><?= esc($hero['subtitle']) ?></h6>
                        <h2><?= esc($hero['title']) ?></h2>
                        <p><?= esc($hero['description']) ?></p>
 
                        <div class="main-button-red">
                            <div>
                                <a href="<?= base_url(ltrim(esc($hero['button_url']), '/')) ?>">
                                    <?= esc($hero['button_text']) ?>
                                </a>
                            </div>
                        </div>
                    </div>
 
                </div>
            </div>
        </div>
    </div>
 
</section>
<!-- 2. BARU SECTION NEWS -->
<section class="upcoming-meetings" id="meetings">
    <div class="container">
        <div class="row">

            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Berita Terpopuler</h2>
                </div>
            </div>

            <?php $i = 0; foreach ($newses as $news): ?>
    <?php if ($i++ == 6) break; ?>

    <div class="col-lg-4 col-md-6 mb-4">
        <div class="meeting-item">

            <div class="thumb">
                <a href="<?= base_url('/news/'.$news['slug']) ?>">
                    <img src="<?= !empty($news['image']) 
                    ? base_url('uploads/'.$news['image']) 
                    : base_url('assets/images/course-01.jpg') ?>">
                </a>
            </div>

            <div class="down-content">
                <a href="<?= base_url('/news/'.$news['slug']) ?>">
                    <h4><?= $news['title'] ?></h4>
                </a>
                <p><?= substr(strip_tags($news['content']),0,80) ?>...</p>
            </div>

        </div>
    </div>
<?php endforeach; ?>

        </div>
    </div>
</section>

<?= $this->include('widget/recent_post') ?>
<?= $this->include('layout/contact_sec') ?>
<?= $this->endSection() ?>