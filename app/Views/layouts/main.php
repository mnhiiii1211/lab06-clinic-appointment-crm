<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? app_config('name', 'Clinic CRM')) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <?php partial('nav'); ?>
    <main class="container">
        <?php partial('flash'); ?>
        <?= $content ?>
    </main>
</body>
</html>
