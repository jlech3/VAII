<?php
/** @var \App\Models\Choreography[] $choreographies */
/** @var string[] $authors */
/** @var \Framework\Support\LinkGenerator $link */

use App\Models\Material;
?>

<div class="page">
    <h1>Knižnica</h1>
    <p id="library-count" aria-live="polite">Počet choreografií: <?= count($choreographies) ?></p>

    <form class="filters" id="library-filters">
        <input type="search" id="filter-text" placeholder="Hľadaj choreografiu alebo súbor…" aria-label="Hľadať">

        <select id="filter-author" aria-label="Autor">
            <option value="">Autor: všetci</option>
            <?php foreach ($authors as $author): ?>
                <option value="<?= e($author) ?>"><?= e($author) ?></option>
            <?php endforeach; ?>
        </select>

        <select id="filter-sort" aria-label="Zoradenie">
            <option value="newest">Najnovšie</option>
            <option value="name">Podľa názvu</option>
            <option value="duration">Podľa dĺžky</option>
        </select>

        <div class="toggle">
            <span>Zobraziť:</span>
            <button type="button" class="active" data-section="">Všetko</button>
            <?php foreach (Material::SECTIONS as $value => $label): ?>
                <button type="button" data-section="<?= $value ?>"><?= $label ?></button>
            <?php endforeach; ?>
        </div>
    </form>

    <div class="cards" id="library-cards">
        <?php foreach ($choreographies as $choreography): ?>
            <!-- data-* atribúty číta library.js pri filtrovaní a triedení -->
            <article class="card"
                     data-id="<?= $choreography->getId() ?>"
                     data-name="<?= e($choreography->getName()) ?>"
                     data-author="<?= e($choreography->getAuthor()) ?>"
                     data-duration="<?= $choreography->getDurationMin() ?>">
                <header class="card-header">
                    <h2><?= e($choreography->getName()) ?></h2>
                    <span class="region"><?= e($choreography->getAuthor()) ?></span>
                </header>
                <p class="card-meta"></p>

                <?php foreach (Material::SECTIONS as $section => $label): ?>
                    <section class="material-group" data-section="<?= $section ?>">
                        <h3><?= $label ?></h3>
                        <ul class="materials">
                            <?php foreach ($choreography->getMaterials() as $material): ?>
                                <?php if ($material->getSection() === $section): ?>
                                    <li data-title="<?= e($material->getTitle()) ?>">
                                        <span class="file-type"><?= Material::TYPES[$material->getType()] ?></span>
                                        <span class="file-name"><?= e($material->getTitle()) ?></span>
                                    </li>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </ul>
                    </section>
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </div>

    <script src="<?= $link->asset('js/library.js') ?>" defer></script>
</div>