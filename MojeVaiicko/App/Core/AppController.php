<?php

namespace App\Core;

use App\Auth\UserIdentity;
use App\Helpers\Ui;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Spoločný predok kontrolérov aplikácie (nie je v App\Controllers, aby sa nedal zavolať cez URL).
 *
 * Autorizácia: každý kontrolér implementuje authorize(). Ak vráti false, framework Vaííčko
 * neprihláseného používateľa presmeruje na prihlásenie a prihlásenému vráti chybu 403.
 * Kontrola teda prebieha na serveri pri každej požiadavke – aj pri priamom zadaní URL.
 */
abstract class AppController extends BaseController
{
    /** Kľúč v session, kam si pamätáme stránku, na ktorú chcel neprihlásený používateľ ísť */
    public const AFTER_LOGIN_KEY = 'after_login_url';

    private ?bool $adminCache = null;

    protected function identity(): ?UserIdentity
    {
        $identity = $this->user->getIdentity();
        return $identity instanceof UserIdentity ? $identity : null;
    }

    /**
     * ID prihláseného používateľa alebo null.
     */
    protected function userId(): ?int
    {
        return $this->identity()?->getId();
    }

    /**
     * Rolu overujeme v databáze (nie len v session), aby sa odobratie práv prejavilo okamžite.
     */
    protected function isAdmin(): bool
    {
        if ($this->adminCache === null) {
            $id = $this->userId();
            $this->adminCache = $id !== null && (User::getOne($id)?->isAdmin() ?? false);
        }
        return $this->adminCache;
    }

    /**
     * Pravidlo „len pre prihlásených“. Neprihlásenému si zapamätá požadovanú stránku,
     * aby sa na ňu po prihlásení vrátil (len pri GET – formuláre neopakujeme).
     */
    protected function requireLogin(Request $request): bool
    {
        if ($this->user->isLoggedIn()) {
            return true;
        }
        if ($request->isGet()) {
            $_SESSION[self::AFTER_LOGIN_KEY] = '?' . ($_SERVER['QUERY_STRING'] ?? '');
        }
        return false;
    }

    /**
     * Pravidlo „len pre administrátora“.
     */
    protected function requireAdmin(Request $request): bool
    {
        return $this->requireLogin($request) && $this->isAdmin();
    }

    protected function flash(string $message, string $type = 'success'): void
    {
        Ui::flash($message, $type);
    }

    /**
     * Presmeruje späť na interný odkaz z parametra `return` (len relatívne „?c=…“), inak na $fallback.
     */
    protected function redirectBack(Request $request, string $fallback): Response
    {
        $return = (string)($request->value('return') ?? '');
        if ($return !== '' && str_starts_with($return, '?') && !preg_match('/[\r\n]/', $return)) {
            return $this->redirect($return);
        }
        return $this->redirect($fallback);
    }
}
