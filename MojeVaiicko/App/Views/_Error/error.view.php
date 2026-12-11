<?php

/** @var \Framework\Http\HttpException $exception */
/** @var bool $showDetail */
/** @var \Framework\Support\View $view */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Auth\AppUser $user */

use App\Helpers\Ui;

$view->setLayout(null);
$code = (int)$exception->getCode();
[$heading, $text, $icon] = match ($code) {
    403 => ['Sem nemáš prístup', 'Na túto stránku alebo akciu nemáš oprávnenie. Ak si myslíš, že ide o chybu, prihlás sa iným účtom.', 'bi-shield-lock'],
    404 => ['Stránka sa nenašla', 'Hľadaný recept alebo stránka neexistuje, prípadne bola zmazaná.', 'bi-search'],
    default => ['Niečo sa pokazilo', 'Pri spracovaní požiadavky nastala chyba. Skús to prosím znova o chvíľu.', 'bi-exclamation-triangle'],
};
if ($code === 403 && str_starts_with($exception->getMessage(), 'CSRF')) {
    [$heading, $text, $icon] = ['Platnosť formulára vypršala', 'Z bezpečnostných dôvodov sme požiadavku neprijali. Vráť sa späť, obnov stránku a skús to znova.', 'bi-shield-exclamation'];
}
$home = isset($link) ? $link->url('recipe.index') : '?c=recipe';
$css = isset($link) ? $link->asset('css/style.css') : '/css/style.css';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $code ?> · SmartRecipe Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($css) ?>?v=<?= (string)@filemtime(dirname(__DIR__, 3) . '/public/css/style.css') ?>">
</head>
<body class="auth-body">
<main class="auth-wrap">
    <div class="auth-card error-card">
        <i class="bi <?= $icon ?> error-icon"></i>
        <p class="error-code">Chyba <?= $code ?></p>
        <h1><?= e($heading) ?></h1>
        <p class="auth-lead"><?= e($text) ?></p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="<?= e($home) ?>" class="btn btn-brand"><i class="bi bi-house"></i> Na recepty</a>
            <?php if ($code === 403 && isset($user) && $user->isLoggedIn()): ?>
                <form method="post" action="?c=auth&amp;a=logout" class="m-0">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="btn btn-light-outline">Prihlásiť sa inak</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($showDetail && $code != 500 && $code != 403 && $code != 404): ?>
        <details class="error-detail"><summary>Technické detaily</summary>
            <?= e(get_class($exception)) ?>: <strong><?= e($exception->getMessage()) ?></strong>
            in file <strong><?= e($exception->getFile()) ?></strong> at line <strong><?= e($exception->getLine()) ?></strong>
            <pre><?= e($exception->getTraceAsString()) ?></pre>
        </details>
    <?php endif; ?>
    <?php if ($showDetail && $code == 500): ?>
        <details class="error-detail" open><summary>Technické detaily (SHOW_EXCEPTION_DETAILS)</summary>
            <?php $ex = $exception; while ($ex !== null): ?>
                <?= e(get_class($ex)) ?>: <strong><?= e($ex->getMessage()) ?></strong>
                in file <strong><?= e($ex->getFile()) ?></strong> at line <strong><?= e($ex->getLine()) ?></strong>
                <pre><?= e($ex->getTraceAsString()) ?></pre>
                <?php $ex = $ex->getPrevious(); ?>
            <?php endwhile; ?>
        </details>
    <?php endif; ?>
</main>
</body>
</html>
