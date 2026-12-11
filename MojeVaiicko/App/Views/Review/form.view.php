<?php
/**
 * Formulár hodnotenia. Autor sa neberie z formulára – je to vždy prihlásený používateľ.
 *
 * @var \App\Models\Review $review
 * @var \App\Models\Recipe[] $recipes
 * @var array<string, string> $errors
 * @var \Framework\Support\LinkGenerator $link
 * @var \Framework\Auth\AppUser $user
 */

use App\Helpers\Ui;

$isEdit = $review->getId() !== null;
Ui::setTitle($isEdit ? 'Upraviť hodnotenie' : 'Pridať hodnotenie');
$err = fn(string $key) => isset($errors[$key])
        ? '<div class="field-error"><i class="bi bi-exclamation-circle"></i> ' . e($errors[$key]) . '</div>' : '';
$backUrl = $link->url('review.index', $review->getRecipeId() ? ['recipe_id' => $review->getRecipeId()] : []);
$currentRating = (int)($review->getRating() ?? 5);
?>
<div class="page-container narrow-page">
    <nav class="crumbs pt-4" aria-label="Omrvinková navigácia">
        <a href="<?= $backUrl ?>" class="crumbs-back"><i class="bi bi-arrow-left"></i> Späť na hodnotenia</a>
    </nav>
    <div class="page-head">
        <div>
            <h1><?= $isEdit ? 'Upraviť hodnotenie' : 'Ohodnoť recept' ?></h1>
            <p>Hodnotenie sa zobrazí pod menom <strong><?= e($isEdit ? $review->getAuthorName() : $user->getName()) ?></strong>.</p>
        </div>
    </div>

    <form action="<?= $link->url('review.save') ?>" method="post" class="card-box" novalidate data-validate>
        <?= \App\Core\Csrf::field() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $review->getId() ?>">
        <?php endif; ?>

        <div class="mb-3">
            <label for="recipe_id" class="form-label">Recept</label>
            <select id="recipe_id" name="recipe_id" class="form-select<?= isset($errors['recipe_id']) ? ' is-invalid' : '' ?>" required>
                <option value="" disabled <?= $review->getRecipeId() ? '' : 'selected' ?>>Vyber recept</option>
                <?php foreach ($recipes as $recipe): ?>
                    <option value="<?= $recipe->getId() ?>" <?= $review->getRecipeId() === $recipe->getId() ? 'selected' : '' ?>>
                        <?= e($recipe->getTitle()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= $err('recipe_id') ?>
        </div>

        <div class="mb-3">
            <span class="form-label d-block">Hodnotenie</span>
            <div class="star-input" role="radiogroup" aria-label="Počet hviezdičiek">
                <?php for ($i = 5; $i >= 1; $i--): ?>
                    <input type="radio" id="rating<?= $i ?>" name="rating" value="<?= $i ?>" required <?= $currentRating === $i ? 'checked' : '' ?>>
                    <label for="rating<?= $i ?>" title="<?= $i ?> z 5"><i class="bi bi-star-fill"></i></label>
                <?php endfor; ?>
            </div>
            <?= $err('rating') ?>
        </div>

        <div class="mb-3">
            <label for="comment" class="form-label">Komentár <span class="text-muted fw-normal">(nepovinný)</span></label>
            <textarea id="comment" name="comment" class="form-control<?= isset($errors['comment']) ? ' is-invalid' : '' ?>"
                      rows="4" maxlength="2000" data-counter placeholder="Ako ti recept chutil? Čo by si zmenil(a)?"><?= e($review->getComment() ?? '') ?></textarea>
            <?= $err('comment') ?>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-brand"><i class="bi bi-check-lg"></i> <?= $isEdit ? 'Uložiť zmeny' : 'Odoslať hodnotenie' ?></button>
            <a href="<?= $backUrl ?>" class="btn btn-light-outline">Zrušiť</a>
        </div>
    </form>
</div>
