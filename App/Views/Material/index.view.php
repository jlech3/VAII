<?php
/** @var \App\Models\Choreography $choreography */
/** @var \App\Models\Material[] $materials */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Material;
?>

<div class="page">
    <h1>Materiály: <?= e($choreography->getName()) ?></h1>
    <a href="<?= $link->url('choreography.index') ?>">← Späť na choreografie</a>
    <a class="btn btn-primary"
       href="<?= $link->url('material.create', ['choreography_id' => $choreography->getId()]) ?>">Pridať materiál</a>

    <?php if (empty($materials)): ?>
        <p>Táto choreografia zatiaľ nemá žiadny materiál.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
            <tr>
                <th>Názov</th>
                <th>Zložka</th>
                <th>Typ</th>
                <th></th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($materials as $material): ?>
                <tr>
                    <td><?= e($material->getTitle()) ?></td>
                    <td><?= Material::SECTIONS[$material->getSection()] ?></td>
                    <td><?= Material::TYPES[$material->getType()] ?></td>
                    <td><a href="<?= $link->url('material.edit', ['id' => $material->getId()]) ?>">Upraviť</a></td>
                    <td>
                        <form action="<?= $link->url('material.delete', ['id' => $material->getId()]) ?>" method="post">
                            <button type="submit">Zmazať</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>