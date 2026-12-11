<?php

/** @var array<string, string> $errors */
/** @var array{name: string, username: string} $values */
/** @var \Framework\Support\LinkGenerator $link */
/** @var \Framework\Support\View $view */

use App\Helpers\Ui;

$view->setLayout('auth');
Ui::setTitle('Registrácia');
$err = fn(string $key) => isset($errors[$key])
    ? '<div class="field-error"><i class="bi bi-exclamation-circle"></i> ' . e($errors[$key]) . '</div>' : '';
$invalid = fn(string $key) => isset($errors[$key]) ? ' is-invalid' : '';
?>
<div class="auth-card">
    <h1>Vytvor si účet</h1>
    <p class="auth-lead">Ukladaj si obľúbené recepty, plánuj týždeň a zdieľaj vlastné recepty.</p>

    <form method="post" action="<?= $link->url('auth.register') ?>" novalidate data-validate>
        <?= \App\Core\Csrf::field() ?>
        <div class="mb-3">
            <label for="name" class="form-label">Meno a priezvisko</label>
            <input name="name" type="text" id="name" class="form-control<?= $invalid('name') ?>" minlength="2" maxlength="100"
                   value="<?= e($values['name']) ?>" autocomplete="name" required autofocus>
            <?= $err('name') ?>
        </div>
        <div class="mb-3">
            <label for="username" class="form-label">Používateľské meno</label>
            <input name="username" type="text" id="username" class="form-control<?= $invalid('username') ?>" maxlength="50"
                   value="<?= e($values['username']) ?>" autocomplete="username" required
                   pattern="[a-zA-Z0-9._\-]{3,50}"
                   data-msg-pattern="Použi 3 – 50 znakov: písmená bez diakritiky, číslice a . _ -"
                   data-username-check="<?= $link->url('auth.checkUsername') ?>">
            <?= $err('username') ?>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Heslo</label>
            <input name="password" type="password" id="password" class="form-control<?= $invalid('password') ?>"
                   autocomplete="new-password" minlength="6" required>
            <?= $err('password') ?>
        </div>
        <div class="mb-3">
            <label for="password_again" class="form-label">Heslo znova</label>
            <input name="password_again" type="password" id="password_again" class="form-control<?= $invalid('password_again') ?>"
                   autocomplete="new-password" required
                   data-match="#password" data-msg-match="Heslá sa nezhodujú.">
            <?= $err('password_again') ?>
        </div>
        <button class="btn btn-brand w-100" type="submit">Vytvoriť účet</button>
    </form>

    <p class="auth-switch">Už máš účet? <a href="<?= $link->url('auth.login') ?>" class="link-brand">Prihlás sa</a></p>
</div>
<a class="auth-back" href="<?= $link->url('recipe.index') ?>"><i class="bi bi-arrow-left"></i> Späť na recepty</a>
