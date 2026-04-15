<section class="our-courses">
  <div class="container">
    <div class="row">

      <div class="col-lg-12">
        <div class="section-heading">
          <h2>Berita Terbaru</h2>
        </div>
      </div>

      <div class="col-lg-12">
        <div class="owl-courses-item owl-carousel">

          <?php foreach ($recent_news as $news): ?>
          <div class="item">

            <img src="<?= !empty($news['image']) 
                ? base_url('uploads/'.$news['image']) 
                : base_url('assets/images/course-01.jpg') ?>">

            <div class="down-content">
              <h4><?= $news['title'] ?></h4>

<p class="excerpt">
    <?= substr(strip_tags($news['content']), 0, 60) ?>...
</p>

              <div class="info">
                <span><?= date('d M Y', strtotime($news['created_at'])) ?></span>
              </div>
            </div>

          </div>
          <?php endforeach; ?>

        </div>
      </div>

    </div>
  </div>
</section>