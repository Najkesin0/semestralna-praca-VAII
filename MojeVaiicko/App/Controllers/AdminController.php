<?php

namespace App\Controllers;

use App\Core\AppController;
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
            'role', 'deleteUser' => $request->isPost(),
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
