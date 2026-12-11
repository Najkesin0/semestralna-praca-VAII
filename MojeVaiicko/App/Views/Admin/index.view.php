<?php
/**
 * Správa – len pre administrátora.
 *
 * @var \App\Models\User[] $users
 * @var array<int, int> $recipeCounts
 * @var \App\Models\Recipe[] $recipes
 * @var int $reviewCount
 * @var \App\Models\Category[] $categories
 * @var int $currentUserId
 * @var \Framework\Support\LinkGenerator $link
 */

use App\Helpers\Ui;
use App\Models\Category;
use App\Models\User;

Ui::setTitle('Správa');
$authors = [];
foreach ($users as $u) {
    $authors[$u->getId()] = $u->getName();
}
?>
<div class="page-container">
    <div class="page-head">
        <div>
            <h1>Správa aplikácie</h1>
            <p>Táto časť je dostupná len pre rolu <strong>Administrátor</strong>.</p>
        </div>
        <a href="<?= $link->url('review.index') ?>" class="btn btn-light-outline"><i class="bi bi-star"></i> Spravovať hodnotenia</a>
    </div>

    <div class="stat-row">
        <div class="card-box stat"><strong><?= count($users) ?></strong><span>používateľov</span></div>
        <div class="card-box stat"><strong><?= count($recipes) ?></strong><span>receptov</span></div>
        <div class="card-box stat"><strong><?= $reviewCount ?></strong><span>hodnotení</span></div>
    </div>

    <section class="card-box admin-section">
        <h2>Používatelia</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr><th>Meno</th><th>Prihlasovacie meno</th><th>Rola</th><th>Recepty</th><th class="text-end">Akcie</th></tr>
                </thead>
                <tbody>
                <?php foreach ($users as $u): ?>
                    <?php $isSelf = $u->getId() === $currentUserId; ?>
                    <tr>
                        <td><strong><?= e($u->getName()) ?></strong><?= $isSelf ? ' <span class="tag tag-green">Ty</span>' : '' ?></td>
                        <td><code><?= e($u->getUsername()) ?></code></td>
                        <td>
                            <?php if ($isSelf): ?>
                                <span class="tag <?= $u->isAdmin() ? 'tag-orange' : 'tag-green' ?>"><?= e(User::ROLES[$u->getRole()]) ?></span>
                            <?php else: ?>
                                <form method="post" action="<?= $link->url('admin.role') ?>" data-autosubmit class="m-0">
                                    <?= \App\Core\Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= $u->getId() ?>">
                                    <select name="role" class="form-select form-select-sm" aria-label="Rola používateľa <?= e($u->getName()) ?>">
                                        <?php foreach (User::ROLES as $value => $label): ?>
                                            <option value="<?= $value ?>" <?= $u->getRole() === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <noscript><button class="btn btn-sm btn-light-outline mt-1">Uložiť</button></noscript>
                                </form>
                            <?php endif; ?>
                        </td>
                        <td><?= $recipeCounts[$u->getId()] ?? 0 ?></td>
                        <td class="text-end">
                            <?php if (!$isSelf): ?>
                                <form method="post" action="<?= $link->url('admin.deleteUser') ?>" class="m-0 d-inline"
                                      data-confirm="Naozaj zmazať používateľa <?= e($u->getName()) ?>? Zmažú sa aj jeho recepty, obľúbené a plán.">
                                    <?= \App\Core\Csrf::field() ?>
                                    <input type="hidden" name="id" value="<?= $u->getId() ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3"></i> Zmazať</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <section class="card-box admin-section" id="kategorie">
        <h2>Kategórie receptov</h2>
        <p class="text-muted small">Názov upravíš priamo v tabuľke – zmena sa uloží bez obnovenia stránky.
            Zmazať sa dá len kategória, v ktorej nie je žiadny recept.</p>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr><th>Názov</th><th>Recepty</th><th class="text-end">Akcie</th></tr>
                </thead>
                <tbody>
                <?php foreach ($categories as $category): ?>
                    <?php $count = $category->getRecipeCount(); ?>
                    <tr>
                        <td>
                            <form method="post" action="<?= $link->url('admin.categorySave') ?>" class="inline-edit m-0"
                                  data-ajax-form data-validate novalidate>
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                <label class="visually-hidden" for="cat<?= $category->getId() ?>">Názov kategórie</label>
                                <input type="text" id="cat<?= $category->getId() ?>" name="name" class="form-control form-control-sm"
                                       value="<?= e($category->getName()) ?>" required
                                       minlength="<?= Category::NAME_MIN ?>" maxlength="<?= Category::NAME_MAX ?>">
                                <button type="submit" class="btn btn-outline-brand btn-sm" title="Uložiť názov"
                                        aria-label="Uložiť názov kategórie"><i class="bi bi-check-lg"></i></button>
                            </form>
                        </td>
                        <td><?= $count ?></td>
                        <td class="text-end">
                            <form method="post" action="<?= $link->url('admin.categoryDelete') ?>" class="m-0 d-inline"
                                  data-confirm="Naozaj zmazať kategóriu „<?= e($category->getName()) ?>“?">
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $category->getId() ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm" <?= $count > 0 ? 'disabled title="Kategória obsahuje recepty"' : '' ?>>
                                    <i class="bi bi-trash3"></i> Zmazať
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <form method="post" action="<?= $link->url('admin.categorySave') ?>" class="category-add" data-validate novalidate>
            <?= \App\Core\Csrf::field() ?>
            <label class="form-label" for="newCategory">Nová kategória</label>
            <div class="d-flex gap-2 align-items-start">
                <div class="flex-grow-1">
                    <input type="text" id="newCategory" name="name" class="form-control" placeholder="Napr. Polievky"
                           required minlength="<?= Category::NAME_MIN ?>" maxlength="<?= Category::NAME_MAX ?>">
                </div>
                <button type="submit" class="btn btn-brand"><i class="bi bi-plus-lg"></i> Pridať</button>
            </div>
        </form>
    </section>

    <section class="card-box admin-section">
        <h2>Všetky recepty</h2>
        <p class="text-muted small">Administrátor môže upraviť alebo zmazať ktorýkoľvek recept, aj keď nie je jeho autorom.</p>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                <tr><th>Recept</th><th>Autor</th><th>Kategória</th><th class="text-end">Akcie</th></tr>
                </thead>
                <tbody>
                <?php foreach ($recipes as $r): ?>
                    <tr>
                        <td><a href="<?= $link->url('recipe.show', ['id' => $r->getId()]) ?>"><?= e($r->getTitle()) ?></a></td>
                        <td><?= e($authors[$r->getUserId()] ?? '–') ?></td>
                        <td><?= e($r->getCategory()) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="<?= $link->url('recipe.edit', ['id' => $r->getId()]) ?>" class="btn btn-outline-brand btn-sm"><i class="bi bi-pencil"></i> Upraviť</a>
                            <form method="post" action="<?= $link->url('recipe.delete') ?>" class="m-0 d-inline"
                                  data-confirm="Naozaj zmazať recept „<?= e($r->getTitle()) ?>“?">
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="id" value="<?= $r->getId() ?>">
                                <input type="hidden" name="return" value="<?= e($link->url('admin.index')) ?>">
                                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3"></i> Zmazať</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
