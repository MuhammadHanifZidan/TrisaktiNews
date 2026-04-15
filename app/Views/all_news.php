<?= $this->extend('layout/post_layout') ?>
<?= $this->section('content') ?>

<!-- Heading -->
<section class="heading-page header-text" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h6>Informasi Terkini</h6>
                <h2>Semua Berita</h2>
            </div>
        </div>
    </div>
</section>

<!-- News List -->
<section class="meetings-page" id="meetings">
    <div class="container">
        <div class="row">
            <?php if (!empty($newses)): ?>
                <?php foreach ($newses as $news): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="meeting-item">
                            <div class="thumb">
                                <a href="<?= base_url('news/' . $news['slug']) ?>">
                                    <img src="<?= !empty($news['image'])
                                        ? base_url('uploads/' . $news['image'])
                                        : base_url('assets/images/course-01.jpg') ?>"
                                        alt="<?= esc($news['title']) ?>">
                                </a>
                            </div>
                            <div class="down-content">
                                <a href="<?= base_url('news/' . $news['slug']) ?>">
                                    <h4><?= esc($news['title']) ?></h4>
                                </a>
                                <p><?= substr(strip_tags($news['content']), 0, 100) ?>...</p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p style="color:#fff; text-align:center; padding: 40px 0;">Belum ada berita yang tersedia.</p>
                </div>
            <?php endif; ?>

        </div><!-- end row cards -->

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
            <div class="row">
                <div class="col-lg-12">
                    <div class="pagination">
                        <?= $pager->links('news_pagination', 'default_full') ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>