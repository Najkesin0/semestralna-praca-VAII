<?php
/**
 * Obrazovka „Môj plán“ – týždenný plán jedál + nákupný zoznam.
 *
 * @var DateTimeImmutable $monday
 * @var DateTimeImmutable $thisMonday
 * @var array<string, array<string, \App\Models\MealPlan>> $grid
 * @var \App\Models\MealPlan[] $entries
 * @var int $portions
 * @var array $shopping
 * @var string|null $tip
 * @var int $planServings
 * @var \App\Models\Recipe[] $allRecipes
 * @var array<int, true> $favoriteIds
 * @var int $highlight
 * @var \Framework\Support\LinkGenerator $link
 * @var \Framework\Auth\AppUser $user
 */

use App\Helpers\Ui;

Ui::setTitle('Môj plán');
$week = $monday->format('Y-m-d');
$planUrl = $link->url('plan.index', ['week' => $week]);
$isThisWeek = $monday == $thisMonday;
$nextWeekUrl = $link->url('plan.index', ['week' => $thisMonday->modify('+7 days')->format('Y-m-d')]);
$thisWeekUrl = $link->url('plan.index');
$today = (new DateTimeImmutable('today'))->format('Y-m-d');
$itemCount = array_sum(array_map(fn($g) => count($g['items']), $shopping));
$userId = $user->getIdentity()->getId();
?>
<div class="page-container plan-page">
    <div class="page-head">
        <div>
            <h1>Tvoj týždeň, podľa tvojej chuti.</h1>
            <p>Naplánuj si jedlo. Nákupný zoznam nechaj na nás.</p>
        </div>
        <button type="button" class="btn btn-brand" data-bs-toggle="modal" data-bs-target="#planPicker"
                data-date="<?= $isThisWeek ? $today : $week ?>" data-meal="obed">
            <i class="bi bi-plus-lg"></i> Pridať recept do plánu
        </button>
    </div>

    <div class="plan-layout">
        <div class="plan-main">
            <div class="week-bar">
                <div class="week-nav">
                    <a class="icon-btn icon-btn-box" href="<?= $link->url('plan.index', ['week' => $monday->modify('-7 days')->format('Y-m-d')]) ?>"
                       aria-label="Predchádzajúci týždeň"><i class="bi bi-chevron-left"></i></a>
                    <strong class="week-range"><?= e(Ui::weekRange($monday)) ?></strong>
                    <a class="icon-btn icon-btn-box" href="<?= $link->url('plan.index', ['week' => $monday->modify('+7 days')->format('Y-m-d')]) ?>"
                       aria-label="Nasledujúci týždeň"><i class="bi bi-chevron-right"></i></a>
                    <?php if ($isThisWeek): ?>
                        <a href="<?= $nextWeekUrl ?>" class="link-brand small ms-2">Budúci týždeň</a>
                    <?php else: ?>
                        <a href="<?= $thisWeekUrl ?>" class="link-brand small ms-2">Tento týždeň</a>
                    <?php endif; ?>
                </div>
                <div class="week-tools">
                    <form method="post" action="<?= $link->url('plan.servings') ?>" class="people-select" data-autosubmit>
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="week" value="<?= $week ?>">
                        <i class="bi bi-people"></i>
                        <label class="visually-hidden" for="peopleSelect">Počet osôb</label>
                        <select name="servings" id="peopleSelect">
                            <?php for ($n = 1; $n <= 6; $n++): ?>
                                <option value="<?= $n ?>" <?= $n === $planServings ? 'selected' : '' ?>>
                                    Plán pre <?= $n ?> <?= Ui::plural($n, 'osobu', 'osoby', 'osôb') ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <noscript><button class="btn btn-sm btn-light-outline">OK</button></noscript>
                    </form>
                    <div class="dropdown">
                        <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                                aria-label="Ďalšie možnosti"><i class="bi bi-three-dots"></i></button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm">
                            <a class="dropdown-item" href="<?= $link->url('recipe.index') ?>"><i class="bi bi-search"></i> Hľadať recepty</a>
                            <form method="post" action="<?= $link->url('plan.clear') ?>"
                                  data-confirm="Naozaj chceš vymazať všetky jedlá v tomto týždni?">
                                <?= \App\Core\Csrf::field() ?>
                                <input type="hidden" name="week" value="<?= $week ?>">
                                <button type="submit" class="dropdown-item text-danger" <?= $entries === [] ? 'disabled' : '' ?>>
                                    <i class="bi bi-trash3"></i> Vymazať celý týždeň
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="plan-table" role="table" aria-label="Plán jedál na týždeň">
                <div class="plan-row plan-row-head" role="row">
                    <div role="columnheader">Deň</div>
                    <?php foreach (Ui::MEAL_LABELS as $meal => $label): ?>
                        <div role="columnheader"><i class="bi <?= Ui::MEAL_ICONS[$meal] ?>"></i> <?= $label ?></div>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($grid as $date => $slots): ?>
                    <?php
                    $day = new DateTimeImmutable($date);
                    $isWeekend = (int)$day->format('N') >= 6;
                    $isToday = $date === $today;
                    ?>
                    <div class="plan-row <?= $isWeekend ? 'is-weekend' : '' ?> <?= $isToday ? 'is-today' : '' ?>" role="row">
                        <div class="plan-day" role="rowheader">
                            <strong><?= Ui::dayName($day) ?></strong>
                            <span><?= $day->format('j. n.') ?><?= $isToday ? ' · dnes' : '' ?></span>
                        </div>
                        <?php foreach (Ui::MEAL_LABELS as $meal => $mealLabel): ?>
                            <div class="plan-cell" role="cell">
                                <?php if (isset($slots[$meal])): ?>
                                    <?php $entry = $slots[$meal]; $r = $entry->getRecipe(); ?>
                                    <div class="plan-item <?= $highlight === $r?->getId() ? 'is-highlight' : '' ?>">
                                        <?= $r ? Ui::recipeImage($r, $link, 'thumb') : '' ?>
                                        <a href="<?= $link->url('recipe.show', ['id' => $entry->getRecipeId()]) ?>" class="plan-item-text">
                                            <strong><?= e($r?->getTitle() ?? 'Recept') ?></strong>
                                            <span><?= $r?->getTotalTime() ?> min · <?= Ui::servings($entry->getServings()) ?></span>
                                        </a>
                                        <form method="post" action="<?= $link->url('plan.remove') ?>" class="plan-item-remove">
                                            <?= \App\Core\Csrf::field() ?>
                                            <input type="hidden" name="id" value="<?= $entry->getId() ?>">
                                            <button type="submit" aria-label="Odstrániť <?= e($r?->getTitle()) ?> z plánu"
                                                    title="Odstrániť z plánu"><i class="bi bi-x"></i></button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    <button type="button" class="plan-empty" data-bs-toggle="modal" data-bs-target="#planPicker"
                                            data-date="<?= $date ?>" data-meal="<?= $meal ?>"
                                            aria-label="Pridať jedlo – <?= Ui::dayName($day) ?>, <?= mb_strtolower($mealLabel) ?>">
                                        <i class="bi bi-plus"></i> Pridať jedlo
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="plan-status">
                <span><i class="bi bi-check-circle"></i> Všetky zmeny sú uložené</span>
                <span><?= count($entries) ?> z 21 jedál naplánovaných · <?= $portions ?> <?= Ui::plural($portions, 'porcia', 'porcie', 'porcií') ?></span>
            </div>

            <section class="insight">
                <i class="bi bi-stars" aria-hidden="true"></i>
                <div>
                    <strong>Jeden nákup, viac dobrých jedál.</strong>
                    <p><?= e($tip ?? 'Naplánuj viac jedál so spoločnými surovinami – rovnaké položky v nákupnom zozname zlúčime za teba.') ?></p>
                </div>
                <a href="<?= $link->url('recipe.index') ?>" class="btn btn-white">Objaviť recepty</a>
            </section>
        </div>

        <aside class="shopping" id="shopping" data-shopping="<?= e($userId . '-' . $week) ?>"
               data-week-label="<?= e(Ui::weekRange($monday)) ?>">
            <div class="shopping-head">
                <h2><i class="bi bi-basket"></i> Nákupný zoznam</h2>
                <div class="dropdown">
                    <button class="icon-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                            aria-label="Možnosti nákupného zoznamu"><i class="bi bi-three-dots"></i></button>
                    <div class="dropdown-menu dropdown-menu-end shadow-sm">
                        <button type="button" class="dropdown-item" data-shop-all="1"><i class="bi bi-check2-all"></i> Označiť všetko</button>
                        <button type="button" class="dropdown-item" data-shop-all="0"><i class="bi bi-arrow-counterclockwise"></i> Zrušiť označenie</button>
                    </div>
                </div>
            </div>
            <p class="shopping-auto"><i class="bi bi-arrow-repeat"></i> Automaticky z tvojho plánu</p>

            <div class="shopping-progress">
                <span><span data-shop-done>0</span> z <span data-shop-total><?= $itemCount ?></span> položiek už máš</span>
                <span data-shop-percent>0 %</span>
            </div>
            <div class="progress-bar-track"><span data-shop-bar></span></div>

            <div class="shopping-groups">
                <?php if ($shopping === []): ?>
                    <p class="shopping-empty">Keď si naplánuješ jedlá, suroviny sa tu objavia samé.</p>
                <?php endif; ?>
                <?php foreach ($shopping as $code => $group): ?>
                    <details class="shop-group" open>
                        <summary>
                            <i class="bi bi-chevron-down"></i>
                            <span><?= e($group['label']) ?></span>
                            <small><?= count($group['items']) ?> <?= Ui::plural(count($group['items']), 'položka', 'položky', 'položiek') ?></small>
                        </summary>
                        <ul>
                            <?php foreach ($group['items'] as $item): ?>
                                <li>
                                    <label>
                                        <input type="checkbox" data-shop-item="<?= e($item['key']) ?>">
                                        <span class="shop-name"><?= e($item['name']) ?></span>
                                        <span class="shop-amount"><?= e($item['amount'] . ' ' . $item['unit']) ?></span>
                                    </label>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </details>
                <?php endforeach; ?>

                <details class="shop-group" data-custom-group open hidden>
                    <summary><i class="bi bi-chevron-down"></i> <span>Vlastné položky</span> <small data-custom-count></small></summary>
                    <ul data-custom-list></ul>
                </details>
            </div>

            <form class="shop-add" data-shop-add>
                <label class="visually-hidden" for="customItem">Vlastná položka</label>
                <input type="text" id="customItem" placeholder="Napr. kávové zrná" maxlength="60" hidden>
                <button type="button" class="link-brand" data-shop-add-toggle><i class="bi bi-plus-lg"></i> Pridať vlastnú položku</button>
            </form>

            <p class="shopping-note">Rovnaké suroviny sme zlúčili a množstvá prepočítali podľa počtu porcií každého jedla.</p>
            <div class="shopping-actions">
                <button type="button" class="btn btn-brand" data-shop-export><i class="bi bi-download"></i> Exportovať</button>
                <button type="button" class="btn btn-light-outline" data-shop-print><i class="bi bi-printer"></i> Tlačiť</button>
            </div>
        </aside>
    </div>
</div>

<!-- Výber receptu do plánu -->
<div class="modal fade" id="planPicker" tabindex="-1" aria-labelledby="planPickerTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <form class="modal-content" method="post" action="<?= $link->url('plan.add') ?>" data-plan-picker data-validate novalidate>
            <?= \App\Core\Csrf::field() ?>
            <input type="hidden" name="return" value="<?= e($planUrl) ?>">
            <div class="modal-header">
                <h2 class="modal-title" id="planPickerTitle">Pridať jedlo do plánu</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Zavrieť"></button>
            </div>
            <div class="modal-body">
                <div class="picker-controls">
                    <div>
                        <label class="form-label" for="pickerDate">Deň</label>
                        <select class="form-select" id="pickerDate" name="date" required>
                            <?php foreach (array_keys($grid) as $date): ?>
                                <?php $d = new DateTimeImmutable($date); ?>
                                <option value="<?= $date ?>"><?= Ui::dayName($d) ?>, <?= $d->format('j. n.') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <span class="form-label d-block">Jedlo</span>
                        <div class="segmented">
                            <?php foreach (Ui::MEAL_LABELS as $value => $label): ?>
                                <label>
                                    <input type="radio" name="meal_type" value="<?= $value ?>" <?= $value === 'obed' ? 'checked' : '' ?>>
                                    <span><i class="bi <?= Ui::MEAL_ICONS[$value] ?>"></i> <?= $label ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="picker-servings">
                        <label class="form-label" for="pickerServings">Porcie</label>
                        <input type="number" class="form-control" id="pickerServings" name="servings" min="1" max="20" required value="<?= $planServings ?>">
                    </div>
                </div>

                <div class="picker-search">
                    <label class="search-field">
                        <i class="bi bi-search" aria-hidden="true"></i>
                        <span class="visually-hidden">Hľadať recept</span>
                        <input type="search" placeholder="Hľadaj recept…" data-picker-search autocomplete="off">
                    </label>
                    <div class="chip-group" role="group" aria-label="Filter receptov">
                        <button type="button" class="chip active" data-picker-filter="all">Všetky</button>
                        <button type="button" class="chip" data-picker-filter="fav"><i class="bi bi-heart"></i> Obľúbené</button>
                        <button type="button" class="chip" data-picker-filter="mine">Moje</button>
                    </div>
                </div>

                <div class="picker-list" role="radiogroup" aria-label="Recepty">
                    <?php foreach ($allRecipes as $r): ?>
                        <label class="picker-item" data-title="<?= e(mb_strtolower($r->getTitle() . ' ' . $r->getCategory())) ?>"
                               data-fav="<?= isset($favoriteIds[$r->getId()]) ? 1 : 0 ?>"
                               data-mine="<?= $r->isOwnedBy($userId) ? 1 : 0 ?>"
                               data-category="<?= e($r->getCategory()) ?>">
                            <input type="radio" name="recipe_id" value="<?= $r->getId() ?>" required>
                            <?= Ui::recipeImage($r, $link, 'thumb') ?>
                            <span class="picker-item-text">
                                <strong><?= e($r->getTitle()) ?></strong>
                                <span><?= e($r->getCategory()) ?> · <?= $r->getTotalTime() ?> min · <?= (int)$r->getCalories() ?> kcal</span>
                            </span>
                            <?php if (isset($favoriteIds[$r->getId()])): ?><i class="bi bi-heart-fill picker-fav"></i><?php endif; ?>
                            <i class="bi bi-check-circle-fill picker-check"></i>
                        </label>
                    <?php endforeach; ?>
                    <p class="picker-empty" hidden>Žiadny recept nezodpovedá hľadaniu.</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-outline" data-bs-dismiss="modal">Zrušiť</button>
                <button type="submit" class="btn btn-brand"><i class="bi bi-calendar-plus"></i> Pridať do plánu</button>
            </div>
        </form>
    </div>
</div>
