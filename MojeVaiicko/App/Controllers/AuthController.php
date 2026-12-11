<?php

namespace App\Controllers;

use App\Configuration;
use App\Core\AppController;
use App\Models\User;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Prihlásenie, registrácia a odhlásenie.
 */
class AuthController extends AppController
{
    /** Rovnaké pravidlo používa aj klient (atribút pattern vo formulári registrácie) */
    private const USERNAME_PATTERN = '/^[a-zA-Z0-9._-]{3,50}$/';

    /**
     * Prihlásenie a registrácia sú prístupné každému (prihláseného presmerujú preč),
     * odhlásenie len prihlásenému používateľovi.
     */
    protected function authorizeAction(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'login', 'register', 'checkUsername' => true,
            'logout' => $this->user->isLoggedIn(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('recipe.index'));
        }

        $message = null;
        $username = trim((string)$request->post('username'));
        if ($request->isPost()) {
            if ($this->app->getAuthenticator()->login($username, (string)$request->post('password'))) {
                $this->flash('Vitaj späť, ' . $this->app->getAuthenticator()->getUser()->getName() . '!');
                return $this->redirectAfterLogin();
            }
            $message = 'Nesprávne používateľské meno alebo heslo.';
        }

        return $this->html(compact('message', 'username'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('recipe.index'));
        }

        $errors = [];
        $values = ['name' => '', 'username' => ''];

        if ($request->isPost()) {
            $values['name'] = trim((string)$request->post('name'));
            $values['username'] = trim((string)$request->post('username'));
            $password = (string)$request->post('password');
            $passwordAgain = (string)$request->post('password_again');

            if (mb_strlen($values['name']) < 2 || mb_strlen($values['name']) > 100) {
                $errors['name'] = 'Zadaj meno (2 – 100 znakov).';
            }
            if (!preg_match(self::USERNAME_PATTERN, $values['username'])) {
                $errors['username'] = 'Používateľské meno môže obsahovať len písmená bez diakritiky, čísla a . _ - (3 – 50 znakov).';
            } elseif (User::findByUsername($values['username']) !== null) {
                $errors['username'] = 'Toto používateľské meno je už obsadené.';
            }
            if (mb_strlen($password) < 6) {
                $errors['password'] = 'Heslo musí mať aspoň 6 znakov.';
            } elseif ($password !== $passwordAgain) {
                $errors['password_again'] = 'Heslá sa nezhodujú.';
            }

            if ($errors === []) {
                $newUser = new User();
                $newUser->setName($values['name']);
                $newUser->setUsername($values['username']);
                $newUser->setPassword($password); // uloží sa len hash (password_hash)
                $newUser->setRole(User::ROLE_USER); // registráciou vzniká vždy bežný používateľ
                $newUser->setPlanServings(2);
                $newUser->setCreatedAt(date('Y-m-d H:i:s'));
                $newUser->save();

                $this->app->getAuthenticator()->login($values['username'], $password);
                $this->flash('Účet je vytvorený. Vitaj v SmartRecipe Hub, ' . $values['name'] . '!');
                return $this->redirectAfterLogin();
            }
        }

        return $this->html(compact('errors', 'values'));
    }

    /**
     * AJAX: overí, či je používateľské meno platné a voľné (používa formulár registrácie).
     * URL: ?c=auth&a=checkUsername&username=…   Odpoveď: {"valid": bool, "available": bool, "message": string}
     */
    public function checkUsername(Request $request): Response
    {
        $username = trim((string)$request->get('username'));
        if (!preg_match(self::USERNAME_PATTERN, $username)) {
            return $this->json(['valid' => false, 'available' => false,
                'message' => 'Použi 3 – 50 znakov: písmená bez diakritiky, číslice a . _ -']);
        }
        $available = User::findByUsername($username) === null;
        return $this->json([
            'valid' => true,
            'available' => $available,
            'message' => $available ? 'Meno je voľné.' : 'Toto používateľské meno je už obsadené.',
        ]);
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('recipe.index'));
    }

    /**
     * Po prihlásení vráti používateľa na stránku, ktorú chcel pôvodne otvoriť (ak ju poznáme).
     */
    private function redirectAfterLogin(): Response
    {
        $target = $_SESSION[self::AFTER_LOGIN_KEY] ?? null;
        unset($_SESSION[self::AFTER_LOGIN_KEY]);
        if (is_string($target) && str_starts_with($target, '?') && !str_contains($target, 'c=auth')
            && !preg_match('/[\r\n]/', $target)) {
            return $this->redirect($target);
        }
        return $this->redirect($this->url('recipe.index'));
    }
}
