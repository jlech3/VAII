<?php
/** @var string|null $message */
/** @var \Framework\Support\LinkGenerator $link */
?>

<div class="page">
    <section class="auth-card">

        <h1>Vitaj späť</h1>
        <p>Prihlásenie pre členov súboru FS Drienovec.</p> <!-- upresnenie, komu je stránka určená -->

        <?php if ($message !== null): ?>
            <p class="form-error"><?= e($message) ?></p>
        <?php endif; ?>

        <form action="<?= $link->url('auth.login') ?>" method="post" class="form">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" required autofocus>

            <label for="password">Heslo</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn btn-primary">Prihlásiť sa</button>
        </form>

        <p class="auth-switch">
            Ešte nie si členom? <a href="<?= $link->url('auth.register') ?>">Zaregistruj sa →</a>
        </p>
    </section>
</div>