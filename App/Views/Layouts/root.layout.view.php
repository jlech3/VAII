<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */

// adresa aktuálneho kontroléra, podľa nej zvýrazníme položku v menu
$current = $link->url('index');
// obsah hlavičky závisí od prihlásenia
$isLoggedIn = $user->isLoggedIn();
// vzhľad stránky závisí od stránky: úvod a prihlásenie/registrácia sú verejné (tmavá fotka)
$isPublicPage = in_array($current, [$link->url('home.index'), $link->url('auth.index')]);
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= App\Configuration::APP_NAME ?></title>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $link->asset('favicons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $link->asset('favicons/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= $link->asset('favicons/site.webmanifest') ?>">
    <link rel="shortcut icon" href="<?= $link->asset('favicons/favicon.ico') ?>">
    <!-- Písma Amatic SC a Nunito. Zdroj: fonts.google.com -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Amatic+SC:wght@700&family=Nunito:wght@400;700&display=swap">
    <link rel="stylesheet" href="<?= $link->asset('css/style.css') ?>">
</head>
<body class="<?= $isPublicPage ? 'public' : 'portal' ?>">
<header class="site-header">
    <a class="brand" href="<?= $link->url('home.index') ?>">
        <img src="<?= $link->asset('images/logo.svg') ?>" alt="" width="48" height="48">
        <span>FS Drienovec</span>
    </a>

    <?php if ($isLoggedIn): ?>
        <span class="badge">Portál člena</span>

        <nav aria-label="Hlavná navigácia">
            <ul>
                <li><a href="#">Nástenka</a></li>
                <li><a href="#">Kalendár</a></li>
                <li><a href="<?= $link->url('library.index') ?>"
                            <?= $current === $link->url('library.index') ? 'aria-current="page"' : '' ?>>Knižnica</a>
                </li>
                <!-- správu vidí iba vedúci a hlavný vedúci; skutočná ochrana je v authorize() kontroléra -->
                <?php if ($user->hasRole('admin', 'leader')): ?>
                    <li><a href="<?= $link->url('choreography.index') ?>"
                            <?= in_array($current, [$link->url('choreography.index'), $link->url('material.index')]) ? 'aria-current="page"' : '' ?>>Správa choreografií</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <!-- meno prihláseného a odhlásenie -->
        <div class="header-actions">
            <span class="user"><?= e($user->getName()) ?></span>
            <a class="btn btn-outline" href="<?= $link->url('auth.logout') ?>">Odhlásiť sa</a>
        </div>
    <?php else: ?>
        <nav aria-label="Hlavná navigácia">
            <ul>
                <li><a href="<?= $link->url('home.index') ?>"
                            <?= $current === $link->url('home.index') ? 'aria-current="page"' : '' ?>>Úvod</a></li>
                <li><a href="#">Repertoár</a></li>
                <li><a href="#">Vystúpenia</a></li>
                <li><a href="#">O súbore</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <!-- štítok „Pre členov“ – fanúšik hneď vidí, že prihlásenie nie je pre neho -->
            <a class="btn btn-outline btn-members" href="<?= $link->url('auth.login') ?>">
                <span class="btn-label">Pre členov</span>Prihlásiť sa
            </a>
            <a class="btn btn-primary" href="<?= $link->url('auth.register') ?>">Pridaj sa k nám</a>
        </div>
    <?php endif; ?>
</header>

<?php if (!$isPublicPage): ?>
    <!-- v portáli je lem hneď pod navigáciou, na úvode je na konci úvodného bloku -->
    <div class="lem" aria-hidden="true"></div>
<?php endif; ?>
<main>
    <?= $contentHTML ?>
</main>

<div class="lem" aria-hidden="true"></div>

<footer class="site-footer">
    <div>
        <p class="footer-name">FS Drienovec</p>
    </div>

    <div>
        <h2>Kontakt</h2>
        <address>
            <a href="mailto:kontakt@example.com">kontakt@example.com</a><br>
            Bánovce nad Bebravou
        </address>
    </div>

    <div>
        <h2>Sledujte nás</h2>
        <ul>
            <li><a href="#">Facebook</a></li>
            <li><a href="#">Instagram</a></li>
        </ul>
    </div>
</footer>
</body>
</html>
