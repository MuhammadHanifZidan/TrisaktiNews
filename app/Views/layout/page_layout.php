<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Portal Berita' ?></title>

    <!-- GOOGLE FONT -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <!-- TEMPLATE CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/fontawesome.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-edu-meeting.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/owl.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/lightbox.css') ?>">
	<link rel="stylesheet" href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>">
</head>

<body>

    <!-- HEADER TEMPLATE (SUDAH ADA NAVBAR DI DALAMNYA) -->
    <?= $this->include('layout/header') ?>

    <!-- CONTENT -->
    <?= $this->renderSection('content') ?>

    <!-- FOOTER -->
    <?= $this->include('layout/footer') ?>

    <!-- JS TEMPLATE -->
    <script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/owl-carousel.js') ?>"></script>
<script src="<?= base_url('assets/js/lightbox.js') ?>"></script>
<script src="<?= base_url('assets/js/custom.js') ?>"></script></body>

</html>