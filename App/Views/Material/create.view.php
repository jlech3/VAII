<?php
/** @var int $choreographyId */
/** @var \App\Models\Choreography[] $choreographies */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Material;
?>

<div class="page">
    <h1>Nový materiál</h1>

    <form action="<?= $link->url('material.store') ?>" method="post" class="form">
        <label for="choreography_id">Choreografia</label>
        <select id="choreography_id" name="choreography_id" required>
            <?php foreach ($choreographies as $choreography): ?>
                <option value="<?= $choreography->getId() ?>"
                    <?= $choreography->getId() === $choreographyId ? 'selected' : '' ?>>
                    <?= e($choreography->getName()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="title">Názov</label>
        <input type="text" id="title" name="title" required maxlength="150">

        <label for="section">Zložka</label>
        <select id="section" name="section" required>
            <?php foreach (Material::SECTIONS as $value => $label): ?>
                <option value="<?= $value ?>"><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <label for="type">Typ</label>
        <select id="type" name="type" required>
            <?php foreach (Material::TYPES as $value => $label): ?>
                <option value="<?= $value ?>"><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <label for="description">Popis</label>
        <textarea id="description" name="description" rows="3"></textarea>

        <button type="submit" class="btn btn-primary">Uložiť</button>
        <a href="<?= $link->url('material.index', ['choreography_id' => $choreographyId]) ?>">Zrušiť</a>
    </form>
</div>