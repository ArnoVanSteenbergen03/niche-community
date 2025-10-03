<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?= ($title ?? '') . ' ' . $_ENV['SITE_NAME'] ?></title>
        <link rel="stylesheet" href="/css/main.css?v=<?php if ($_ENV['DEV_MODE'] == "true") {
            echo time();
        }
        ; ?>">
        <link rel="apple-touch-icon" sizes="180x180" href="favicon/apple-touch-icon.png">
        <link rel="icon" type="image/png" sizes="32x32" href="favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="16x16" href="favicon/favicon-16x16.png">
        <link rel="manifest" href="favicon/site.webmanifest">
    </head>
    <body>
        <div class="brand">AVSWorks</div>

        <nav class="nav">
            <a class="nav__link <?= ($currentUrl === '/' || $currentUrl === '') ? 'nav__link--active' : '' ?>" href="/">Home</a>
            <a class="nav__link <?= (strpos($currentUrl, '/characters') === 0) ? 'nav__link--active' : '' ?>" href="/characters">Characters</a>
            <a class="nav__link <?= (strpos($currentUrl, '/about') === 0) ? 'nav__link--active' : '' ?>" href="/about">About</a>
        </nav>

        <main
            class="main"><?= $content; ?>
        </main>

        <footer class="footer">
            &copy;
            <?= date('Y'); ?>
            - AVSWorks
        </footer>
    </body>
</html>
