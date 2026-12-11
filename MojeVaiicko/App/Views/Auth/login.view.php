<?php

/** @var string|null $message */
/** @var string|null $username */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

use App\Helpers\Ui;

$view->setLayout('auth');
Ui::setTitle('Prihlásenie');
?>
<div class="auth-card">
    <h1>Vitaj späť</h1>
    <p class="auth-lead">Prihlás sa a pokračuj v plánovaní svojho týždňa.</p>

    <?php if (!empty($message)): ?>
        <div class="flash flash-danger" role="alert"><i class="bi bi-exclamation-circle"></i> <span><?= e($message) ?></span></div>
    <?php endif; ?>

    <form method="post" action="<?= $link->url('auth.login') ?>" data-validate>
        <?= \App\Core\Csrf::field() ?>
        <div class="mb-3">
            <label for="username" class="form-label">Používateľské meno</label>
            <input name="username" type="text" id="username" class="form-control" value="<?= e($username ?? '') ?>"
                   autocomplete="username" required autofocus>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Heslo</label>
            <input name="password" type="password" id="password" class="form-control" autocomplete="current-password" required>
        </div>
        <button class="btn btn-brand w-100" type="submit" name="submit">Prihlásiť sa</button>
    </form>

    <p class="auth-switch">Ešte nemáš účet? <a href="<?= $link->url('auth.register') ?>" class="link-brand">Zaregistruj sa</a></p>
    <p class="auth-hint">Ukážkový účet: <code>martina</code> / <code>martina123</code></p>
</div>
<a class="auth-back" href="<?= $link->url('recipe.index') ?>"><i class="bi bi-arrow-left"></i> Späť na recepty</a>
