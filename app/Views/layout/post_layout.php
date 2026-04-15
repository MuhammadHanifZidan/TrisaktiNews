<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title ?? 'Portal Berita' ?></title>

    <!-- TEMPLATE CSS -->
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-edu-meeting.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/lightbox.css') ?>">
</head>

<body>

    <!-- HEADER dari template -->
    <?= $this->include('layout/header') ?>

    <!-- CONTENT -->
    <?= $this->renderSection('content') ?>

    <!-- FOOTER -->
    <?= $this->include('layout/footer') ?>

    <!-- JS TEMPLATE -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
<script src="<?= base_url('assets/js/lightbox.js') ?>"></script>
<script>
window.addEventListener("scroll", function () {
    let header = document.querySelector(".header-area");

    if (window.scrollY > 50) {
        header.classList.add("background-header");
    } else {
        header.classList.remove("background-header");
    }
});
</script>
<script src="<?= base_url('assets/js/custom.js') ?>"></script>
<script>
$(document).ready(function(){

  $('.owl-courses-item').owlCarousel({
      loop: true,
      margin: 30,
      nav: true,
      dots: true,
      autoplay: true,
      autoplayTimeout: 3000,

      responsive:{
          0:{ items:1 },
          768:{ items:2 },
          992:{ items:3 },
          1200:{ items:4 }
      }
  });

});
</script>
</body>
</html>