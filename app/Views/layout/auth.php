<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Auth' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font dulu sebelum CSS -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700,800">

    <!-- CSS Template (sudah include auth-forms CSS di dalamnya) -->
<link rel="stylesheet" href="/assets/css/templatemo-edu-meeting.css">
    <style>
        /* Pastikan body tidak ada margin/padding yang ganggu */
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
        }
    </style>
</head>

<body>
    <?= $this->renderSection('content') ?>
</body>
</html>