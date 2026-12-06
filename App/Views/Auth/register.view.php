<?php
/** @var string[] $errors */
/** @var bool $success */
/** @var array $data */
/** @var \Framework\Support\LinkGenerator $link */
?>

<!-- registrácia – žiadosť o členstvo podľa návrhu S3 -->
<div class="page">
    <section class="auth-card auth-card-wide">
        <h1>Pridaj sa k nám</h1>

        <?php if ($success): ?>
            <p>Žiadosť o členstvo bola odoslaná. Keď ju vedúci tvojej zložky schváli, budeš sa môcť prihlásiť.</p>
            <a class="btn btn-primary" href="<?= $link->url('home.index') ?>">Späť na úvod</a>
        <?php else: ?>
            <p>Vyplň žiadosť o členstvo. Vedúci tvojej zložky ju schváli a potom sa ti otvorí portál člena.</p>

            <?php if (!empty($errors)): ?>
                <ul class="form-error">
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form action="<?= $link->url('auth.register') ?>" method="post" class="form">
                <div class="form-row">
                    <div class="form-field">
                        <label for="first_name">Meno</label>
                        <input type="text" id="first_name" name="first_name" required maxlength="50"
                               value="<?= e($data['first_name']) ?>">
                    </div>
                    <div class="form-field">
                        <label for="last_name">Priezvisko</label>
                        <input type="text" id="last_name" name="last_name" required maxlength="50"
                               value="<?= e($data['last_name']) ?>">
                    </div>
                </div>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" required maxlength="100" value="<?= e($data['email']) ?>">

                <div class="form-row">
                    <div class="form-field">
                        <label for="password">Heslo</label>
                        <input type="password" id="password" name="password" required minlength="8">
                        <small>Aspoň 8 znakov, jedno číslo.</small>
                    </div>
                    <div class="form-field">
                        <label for="password_again">Heslo znova</label>
                        <input type="password" id="password_again" name="password_again" required minlength="8">
                    </div>
                </div>

                <fieldset class="section-choice">
                    <legend>Do ktorej zložky sa hlásiš?</legend>
                    <label>
                        <input type="radio" name="section" value="music" required
                            <?= $data['section'] === 'music' ? 'checked' : '' ?>>
                        <strong>Hudobná zložka</strong> muzikanti a speváci
                    </label>
                    <label>
                        <input type="radio" name="section" value="dance"
                            <?= $data['section'] === 'dance' ? 'checked' : '' ?>>
                        <strong>Tanečná zložka</strong> tanečníci a tanečnice
                    </label>
                </fieldset>

                <label for="note">Nástroj / poznámka (nepovinné)</label>
                <input type="text" id="note" name="note" maxlength="255" placeholder="napr. husle, kontra, spev…"
                       value="<?= e($data['note']) ?>">

                <label class="checkbox">
                    <input type="checkbox" name="consent" required> Súhlasím so spracovaním osobných údajov
                </label>

                <button type="submit" class="btn btn-primary">Odoslať žiadosť o členstvo</button>
            </form>

            <p class="auth-switch">Už máš účet? <a href="<?= $link->url('auth.login') ?>">Prihlás sa →</a></p>
        <?php endif; ?>
    </section>
</div>
