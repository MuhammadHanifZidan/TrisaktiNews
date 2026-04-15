<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin – Portal Berita Trisakti</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-edu-meeting.css') ?>">
</head>
<body>

<div class="adm-shell">

    <?= $this->include('layout/admin/navbar') ?>

    <main class="adm-main">

        <div class="adm-topbar">
            <span class="adm-topbar-title"><?= $pageTitle ?? 'Dashboard' ?></span>
            <div class="adm-topbar-right">
                <a href="<?= base_url('admin/news/new') ?>" class="adm-btn-new">+ Berita Baru</a>
            </div>
        </div>

        <div class="adm-content">
            <?= $this->renderSection('content') ?>
        </div>

    </main>

</div>

<script src="<?= base_url('js/jquery.min.js') ?>"></script>
<script src="<?= base_url('js/bootstrap.min.js') ?>"></script>

</body>
</html>