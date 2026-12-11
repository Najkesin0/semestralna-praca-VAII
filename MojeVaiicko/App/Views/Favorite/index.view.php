<?php
/**
 * Obrazovka „Obľúbené“ – rovnaké karty ako na stránke Recepty, len uložené recepty.
 *
 * @var \App\Services\RecipeQuery $query
 * @var \App\Models\Recipe[] $recipes
 * @var int $total
 * @var \Framework\Support\LinkGenerator $link
 * @var \Framework\Auth\AppUser $user
 */

use App\Helpers\Ui;

Ui::setTitle('Obľúbené');
$route = 'favorite.index';
$listTitle = 'Tvoje uložené recepty';
$searchPlaceholder = 'Hľadaj medzi obľúbenými receptami...';
$emptyTitle = 'Zatiaľ nemáš žiadne obľúbené recepty';
$emptyText = 'Klikni na srdiečko pri recepte a nájdeš ho tu, keď ho budeš potrebovať.';
$emptyAction = '<a href="' . $link->url('recipe.index') . '" class="btn btn-brand">Objaviť recepty</a>';
?>
<div class="page-container">
    <div class="page-head">
        <div>
            <h1>Obľúbené recepty</h1>
            <p>Recepty, ku ktorým sa rád vraciaš – pekne pokope.</p>
        </div>
        <a href="<?= $link->url('plan.index') ?>" class="btn btn-brand"><i class="bi bi-calendar-plus"></i> Naplánovať týždeň</a>
    </div>

    <?php require __DIR__ . '/../Partials/recipe-listing.php'; ?>
</div>
