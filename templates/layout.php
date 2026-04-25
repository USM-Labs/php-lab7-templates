<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header>
        <h1><?= e($title) ?></h1>
        <p>Один проект из лабораторной №6, но с двумя вариантами представления: нативные PHP-шаблоны и Twig.</p>
        <nav>
            <a href="?view=php">PHP-шаблоны</a>
            <a href="?view=twig">Twig-шаблоны</a>
        </nav>
    </header>

    <main>
        <?php if ($view === 'twig' && !$twigAvailable): ?>
            <p class="notice">Twig еще не установлен. Выполните <code>php composer.phar install</code> или <code>composer install</code> в папке lab7.</p>
        <?php endif; ?>

        <?= $content ?>
    </main>
</body>
</html>
