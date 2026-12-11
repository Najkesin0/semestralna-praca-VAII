<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Category;
use App\Models\Recipe;
use App\Models\Review;
use App\Models\User;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Správa aplikácie – prístupná výhradne používateľom s rolou „admin“.
 * Neprihlásený je presmerovaný na prihlásenie, prihlásený bežný používateľ dostane 403.
 */
class AdminController extends AppController
{
    protected function authorizeAction(Request $request, string $action): bool
    {
        if (!$this->requireAdmin($request)) {
            return false;
        }
        return match ($action) {
            'index' => true,
            'role', 'deleteUser', 'categorySave', 'categoryDelete' => $request->isPost(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        $users = User::getAll(null, [], '`role` ASC, `name` ASC');
        $recipeCounts = [];
        foreach (Recipe::executeRawSQL('SELECT `user_id`, COUNT(*) AS `cnt` FROM `recipes` GROUP BY `user_id`') as $row) {
            $recipeCounts[(int)$row['user_id']] = (int)$row['cnt'];
        }

        return $this->html([
            'users' => $users,
            'recipeCounts' => $recipeCounts,
            'recipes' => Recipe::getAll(null, [], '`created_at` DESC'),
            'reviewCount' => Review::getCount(),
            'categories' => Category::ordered(),
            'currentUserId' => $this->userId(),
        ]);
    }

    /**
     * Zmena roly používateľa (vlastnú rolu si admin zmeniť nemôže, aby sa nezamkol).
     */
    public function role(Request $request): Response
    {
        $target = $this->findOtherUser((int)$request->post('id'));
        $role = (string)$request->post('role');
        if (!array_key_exists($role, User::ROLES)) {
            $this->flash('Neplatná rola.', 'danger');
        } else {
            $target->setRole($role);
            $target->save();
            $this->flash('Používateľ ' . $target->getName() . ' má teraz rolu „' . User::ROLES[$role] . '“.');
        }
        return $this->redirect($this->url('admin.index'));
    }

    /**
     * Zmazanie používateľa (jeho recepty, obľúbené a plán sa zmažú cez ON DELETE CASCADE,
     * hodnotenia zostanú bez prepojenia na účet).
     */
    public function deleteUser(Request $request): Response
    {
        $target = $this->findOtherUser((int)$request->post('id'));
        $name = $target->getName();
        // Hodnotenia zmazaného používateľa zostanú – meno uložíme priamo k nim, lebo účet zanikne
        foreach (Review::getAll('`user_id` = ?', [$target->getId()]) as $review) {
            $review->setAuthor($name);
            $review->save();
        }
        $target->delete();
        $this->flash('Používateľ ' . $name . ' bol zmazaný.');
        return $this->redirect($this->url('admin.index'));
    }

    /**
     * Pridanie novej alebo premenovanie existujúcej kategórie.
     * Premenovanie v tabuľke beží cez AJAX (in-place editing) – vtedy vraciame JSON.
     */
    public function categorySave(Request $request): Response
    {
        $id = (int)$request->post('id');
        $name = trim(preg_replace('/\s+/u', ' ', (string)$request->post('name')));

        $category = $id > 0 ? Category::getOne($id) : new Category();
        if ($category === null) {
            throw new HttpException(404, 'Kategória sa nenašla.');
        }

        $error = null;
        if (mb_strlen($name) < Category::NAME_MIN || mb_strlen($name) > Category::NAME_MAX) {
            $error = 'Názov kategórie musí mať ' . Category::NAME_MIN . ' až ' . Category::NAME_MAX . ' znakov.';
        } elseif (Category::findByName($name, $id) !== null) {
            $error = 'Kategória „' . $name . '“ už existuje.';
        }

        if ($error !== null) {
            if ($request->isAjax()) {
                return $this->json(['ok' => false, 'message' => $error])->setStatusCode(422);
            }
            $this->flash($error, 'danger');
            return $this->redirect($this->url('admin.index') . '#kategorie');
        }

        if ($id === 0) {
            $max = Category::executeRawSQL('SELECT COALESCE(MAX(`position`), 0) AS `m` FROM `categories`')[0]['m'] ?? 0;
            $category->setPosition((int)$max + 1);
            $category->setCreatedAt(date('Y-m-d H:i:s'));
        }
        $category->setName($name);
        $category->save();

        $message = $id > 0 ? 'Kategória bola premenovaná na „' . $name . '“.' : 'Kategória „' . $name . '“ bola pridaná.';
        if ($request->isAjax()) {
            return $this->json(['ok' => true, 'message' => $message, 'name' => $name]);
        }
        $this->flash($message);
        return $this->redirect($this->url('admin.index') . '#kategorie');
    }

    /**
     * Zmazanie kategórie – povolené len ak neobsahuje žiadny recept
     * (v databáze to navyše stráži cudzí kľúč s ON DELETE RESTRICT).
     */
    public function categoryDelete(Request $request): Response
    {
        $category = Category::getOne((int)$request->post('id'));
        if ($category === null) {
            throw new HttpException(404, 'Kategória sa nenašla.');
        }
        $count = $category->getRecipeCount();
        if ($count > 0) {
            $this->flash('Kategóriu „' . $category->getName() . '“ nemožno zmazať – obsahuje ' . $count . ' '
                . \App\Helpers\Ui::plural($count, 'recept', 'recepty', 'receptov') . '. Najprv ich presuň do inej kategórie.', 'danger');
        } else {
            $name = $category->getName();
            $category->delete();
            $this->flash('Kategória „' . $name . '“ bola zmazaná.');
        }
        return $this->redirect($this->url('admin.index') . '#kategorie');
    }

    private function findOtherUser(int $id): User
    {
        $target = User::getOne($id);
        if ($target === null) {
            throw new HttpException(404, 'Používateľ sa nenašiel.');
        }
        if ($target->getId() === $this->userId()) {
            throw new HttpException(403, 'Vlastný účet nemôžeš meniť ani mazať.');
        }
        return $target;
    }
}
