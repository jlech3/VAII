<?php
/** @var \App\Models\Material $material */
/** @var \App\Models\Choreography[] $choreographies */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Material;
?>

<div class="page">
    <h1>Úprava materiálu</h1>

    <form action="<?= $link->url('material.update') ?>" method="post" class="form">
        <input type="hidden" name="id" value="<?= $material->getId() ?>">

        <!-- zmenou choreografie sa materiál presunie k inej choreografii -->
        <label for="choreography_id">Choreografia</label>
        <select id="choreography_id" name="choreography_id" required>
            <?php foreach ($choreographies as $choreography): ?>
                <option value="<?= $choreography->getId() ?>"
                    <?= $choreography->getId() === $material->getChoreographyId() ? 'selected' : '' ?>>
                    <?= e($choreography->getName()) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="title">Názov</label>
        <input type="text" id="title" name="title" required maxlength="150"
               value="<?= e($material->getTitle()) ?>">

        <label for="section">Zložka</label>
        <select id="section" name="section" required>
            <?php foreach (Material::SECTIONS as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $material->getSection() ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <label for="type">Typ</label>
        <select id="type" name="type" required>
            <?php foreach (Material::TYPES as $value => $label): ?>
                <option value="<?= $value ?>" <?= $value === $material->getType() ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <label for="description">Popis</label>
        <textarea id="description" name="description" rows="3"><?= e($material->getDescription()) ?></textarea>

        <button type="submit" class="btn btn-primary">Uložiť zmeny</button>
        <a href="<?= $link->url('material.index', ['choreography_id' => $material->getChoreographyId()]) ?>">Zrušiť</a>
    </form>
</div>