<?= $this->extend('layout/post_layout') ?>

<?= $this->section('content') ?>

<section class="heading-page header-text" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6>Get all details</h6>
                <h2><?= esc($news['title']) ?></h2>
            </div>
        </div>
    </div>
</section>

<section class="meetings-page" id="meetings">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="meeting-single-item">

                            <div class="thumb">
                                <div class="date">
                                    <h6><?= date('M', strtotime($news['created_at'])) ?> <span><?= date('d', strtotime($news['created_at'])) ?></span></h6>
                                </div>
                                <img src="<?= !empty($news['image']) 
                ? base_url('uploads/'.$news['image']) 
                : base_url('assets/images/course-01.jpg') ?>">
                            </div>

                            <div class="down-content">
                                <h4><?= esc($news['title']) ?></h4>

                                <p style="color: gray; font-size: 13px;">
                                    <?= $news['created_at'] ?>
                                </p>

                                <p class="description">
                                    <?= esc($news['content']) ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="main-button-red">
                            <a href="<?= base_url('news') ?>">Back To News List</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>