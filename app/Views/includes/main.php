<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'My App') ?></title>
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

    <?= $this->include('includes/header') ?>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <?= $this->include('includes/footer') ?>

</body>
</html>
