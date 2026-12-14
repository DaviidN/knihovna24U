<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Knihovna') ?> | Knihovna</title>
    <link rel="stylesheet" href="/assets/css/main.css">
    <script src="/assets/js/app.js" defer></script>
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="/" class="logo">
                <span class="logo__mark" aria-hidden="true">📚</span>
                Knihovna
            </a>
            <nav class="site-nav" aria-label="Hlavní navigace">
                <a href="/" class="site-nav__link">Knihy</a>
                <a href="/admin" class="site-nav__link">Administrace</a>
            </nav>
        </div>
    </header>

    <main class="container main">
        <?= $content ?>
    </main>

    <footer class="site-footer">
        <div class="container">© <?= date('Y') ?> Knihovna</div>
    </footer>
</body>
</html>