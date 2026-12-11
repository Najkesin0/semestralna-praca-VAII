<?php
/**
 * Zoznam hodnotení (všetkých alebo jedného receptu).
 *
 * @var \App\Models\Review[] $reviews
 * @var \App\Models\Recipe|null $recipe
 * @var \App\Models\Review|null $myReview
 * @var int|null $currentUserId
 * @var bool $isAdmin
 * @var \Framework\Support\LinkGenerator $link
 * @var \Framework\Auth\AppUser $user
 */

use App\Helpers\Ui;

Ui::setTitle('Hodnotenia');
?>
<div class="page-container">
    <?php if ($recipe): ?>
        <nav class="crumbs pt-4" aria-label="Omrvinková navigácia">
            <a href="<?= $link->url('recipe.show', ['id' => $recipe->getId()]) ?>" class="crumbs-back"><i class="bi bi-arrow-left"></i> Späť na recept</a>
        </nav>
    <?php endif; ?>

    <div class="page-head">
        <div>
            <h1><?= $recipe ? 'Hodnotenia receptu' : 'Všetky hodnotenia' ?></h1>
            <p><?= $recipe ? '„' . e($recipe->getTitle()) . '“' : 'Čo hovoria používatelia na recepty v SmartRecipe Hub.' ?></p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <?php if ($recipe): ?>
                <a href="<?= $link->url('review.index') ?>" class="btn btn-light-outline">Zobraziť všetky</a>
            <?php endif; ?>
            <?php if (!$user->isLoggedIn()): ?>
                <a href="<?= $link->url('auth.login') ?>" class="btn btn-brand"><i class="bi bi-box-arrow-in-right"></i> Prihlás sa a ohodnoť</a>
            <?php elseif ($myReview): ?>
                <a href="<?= $link->url('review.edit', ['id' => $myReview->getId()]) ?>" class="btn btn-brand"><i class="bi bi-pencil"></i> Upraviť moje hodnotenie</a>
            <?php else: ?>
                <a href="<?= $link->url('review.create', $recipe ? ['recipe_id' => $recipe->getId()] : []) ?>" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Pridať hodnotenie</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($reviews)): ?>
        <div class="empty-state">
            <i class="bi bi-star"></i>
            <h3>Zatiaľ tu nie sú žiadne hodnotenia</h3>
            <p>Buď prvý, kto napíše, ako mu recept chutil.</p>
        </div>
    <?php else: ?>
        <div class="review-list">
            <?php foreach ($reviews as $review): ?>
                <?php
                $reviewRecipe = $recipe ? null : $review->getRecipe();
                $canManage = $isAdmin || $review->isOwnedBy($currentUserId);
                ?>
                <article class="review-card <?= $review->isOwnedBy($currentUserId) ? 'is-mine' : '' ?>">
                    <div class="review-head">
                        <?php $authorName = $review->getAuthorName(); ?>
                        <span class="avatar"><?= e(mb_strtoupper(mb_substr($authorName, 0, 1))) ?></span>
                        <div>
                            <strong><?= e($authorName) ?></strong>
                            <?php if ($review->isOwnedBy($currentUserId)): ?><span class="tag tag-green ms-1">Tvoje</span><?php endif; ?>
                            <small><?= e($review->getCreatedAt() ? date('j. n. Y', strtotime($review->getCreatedAt())) : '') ?>
                                <?php if ($reviewRecipe): ?>
                                    · <a href="<?= $link->url('review.index', ['recipe_id' => $reviewRecipe->getId()]) ?>"><?= e($reviewRecipe->getTitle()) ?></a>
                                <?php endif; ?>
                            </small>
                        </div>
                        <span class="stars" title="<?= (int)$review->getRating() ?> z 5">
                            <?= str_repeat('<i class="bi bi-star-fill"></i>', (int)$review->getRating()) . str_repeat('<i class="bi bi-star"></i>', 5 - (int)$review->getRating()) ?>
                        </span>
                    </div>
                    <?php if ($review->getComment()): ?>
                        <p><?= nl2br(e($review->getComment())) ?></p>
                    <?php endif; ?>
                    <?php if ($canManage): ?>
                        <div class="review-actions">
                            <a href="<?= $link->url('review.edit', ['id' => $review->getId()]) ?>" class="btn btn-outline-brand btn-sm"><i class="bi bi-pencil"></i> Upraviť</a>
                            <form method="post" action="<?= $link->url('review.delete') ?>" data-confirm="Naozaj chceš zmazať toto hodnotenie?">
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $review->getId() ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3"></i> Zmazať</button>
                            </form>
                            <?php if (!$review->isOwnedBy($currentUserId)): ?>
                                <span class="admin-note"><i class="bi bi-shield-lock"></i> ako administrátor</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
