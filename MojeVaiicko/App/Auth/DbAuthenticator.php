<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Autentifikácia voči tabuľke `users` (rozširuje SessionAuthenticator frameworku Vaííčko).
 * Heslá sú v databáze uložené len ako hash (password_hash / bcrypt), overujú sa cez password_verify.
 */
class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByUsername(trim($username));
        if ($user === null || !password_verify($password, (string)$user->getPasswordHash())) {
            return null;
        }

        // Ak PHP medzičasom používa silnejší algoritmus, hash pri prihlásení aktualizujeme
        if (password_needs_rehash((string)$user->getPasswordHash(), PASSWORD_DEFAULT)) {
            $user->setPassword($password);
            $user->save();
        }

        return new UserIdentity($user->getId(), $user->getUsername(), $user->getName(), $user->getRole());
    }

    public function login(string $username, string $password): bool
    {
        $success = parent::login($username, $password);
        if ($success && session_status() === PHP_SESSION_ACTIVE) {
            // Nové ID session po prihlásení – ochrana pred „session fixation“
            session_regenerate_id(true);
        }
        return $success;
    }
}
