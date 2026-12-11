<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Recipe;
use App\Models\Review;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Hodnotenia receptov (CRUD).
 *
 * Oprávnenia:
 *  - index           … ktokoľvek
 *  - create, save    … prihlásený používateľ (autor sa doplní z prihláseného účtu, nedá sa podvrhnúť)
 *  - edit, save (úprava), delete … len autor hodnotenia alebo administrátor
 *  - save, delete    … len metódou POST
 */
class ReviewController extends AppController
{
    protected function authorizeAction(Request $request, string $action): bool
    {
        switch ($action) {
            case 'index':
                return true;
            case 'create':
                return $this->requireLogin($request);
            case 'edit':
                return $this->requireLogin($request) && $this->canManageId((int)$request->get('id'));
            case 'save':
                $id = (int)$request->post('id');
                return $this->requireLogin($request) && $request->isPost() && ($id === 0 || $this->canManageId($id));
            case 'delete':
                return $this->requireLogin($request) && $request->isPost() && $this->canManageId((int)$request->post('id'));
            default:
                return false;
        }
    }

    public function index(Request $request): Response
    {
        $recipeId = $request->get('recipe_id');
        $recipe = $recipeId ? Recipe::getOne((int)$recipeId) : null;

        if ($recipe) {
            $reviews = Review::getAll('`recipe_id` = ?', [$recipe->getId()], '`created_at` DESC, `id` DESC');
        } else {
            $reviews = Review::getAll(null, [], '`created_at` DESC, `id` DESC');
        }

        $myReview = null;
        if ($recipe && $this->userId() !== null) {
            $found = Review::getAll('`recipe_id` = ? AND `user_id` = ?', [$recipe->getId(), $this->userId()], null, 1);
            $myReview = $found[0] ?? null;
        }

        return $this->html([
            'reviews' => $reviews,
            'recipe' => $recipe,
            'myReview' => $myReview,
            'currentUserId' => $this->userId(),
            'isAdmin' => $this->isAdmin(),
        ]);
    }

    public function create(Request $request): Response
    {
        $review = new Review();
        $recipeId = (int)$request->get('recipe_id');
        if ($recipeId) {
            // Každý používateľ môže recept hodnotiť len raz – ak už hodnotil, otvoríme úpravu
            $existing = Review::getAll('`recipe_id` = ? AND `user_id` = ?', [$recipeId, $this->userId()], null, 1);
            if ($existing !== []) {
                $this->flash('Tento recept si už hodnotil(a) – môžeš svoje hodnotenie upraviť.');
                return $this->redirect($this->url('review.edit', ['id' => $existing[0]->getId()]));
            }
            $review->setRecipeId($recipeId);
        }
        $review->setRating(5);

        return $this->html([
            'review' => $review,
            'recipes' => Recipe::getAll(null, [], '`title` ASC'),
            'errors' => [],
        ], 'form');
    }

    public function edit(Request $request): Response
    {
        $review = $this->findReview((int)$request->get('id'));

        return $this->html([
            'review' => $review,
            'recipes' => Recipe::getAll(null, [], '`title` ASC'),
            'errors' => [],
        ], 'form');
    }

    public function save(Request $request): Response
    {
        $id = (int)$request->post('id');
        $review = $id ? $this->findReview($id) : new Review();
        $errors = [];

        $recipe = Recipe::getOne((int)$request->post('recipe_id'));
        $rating = (int)$request->post('rating');
        $comment = trim((string)$request->post('comment'));

        if ($recipe === null) {
            $errors['recipe_id'] = 'Vyber recept, ktorý hodnotíš.';
        }
        if ($rating < 1 || $rating > 5) {
            $errors['rating'] = 'Hodnotenie musí byť 1 až 5 hviezdičiek.';
        }
        if (mb_strlen($comment) > 2000) {
            $errors['comment'] = 'Komentár môže mať najviac 2000 znakov.';
        }

        // Nové hodnotenie patrí prihlásenému používateľovi; pri úprave sa autor nemení (ani keď upravuje admin)
        if (!$id) {
            $review->setUserId($this->userId());
            $review->setAuthor(null); // meno autora sa berie z tabuľky users cez user_id
            $review->setCreatedAt(date('Y-m-d H:i:s'));
        }
        if ($recipe !== null) {
            $duplicate = Review::getAll(
                '`recipe_id` = ? AND `user_id` = ? AND `id` <> ?',
                [$recipe->getId(), $review->getUserId(), (int)$review->getId()],
                null,
                1
            );
            if ($review->getUserId() !== null && $duplicate !== []) {
                $errors['recipe_id'] = 'Tento recept už má hodnotenie od tohto používateľa.';
            }
            $review->setRecipeId($recipe->getId());
        }
        $review->setRating(max(1, min(5, $rating)));
        $review->setComment($comment !== '' ? $comment : null);

        if ($errors !== []) {
            return $this->html([
                'review' => $review,
                'recipes' => Recipe::getAll(null, [], '`title` ASC'),
                'errors' => $errors,
            ], 'form');
        }

        $review->save();
        $this->flash($id ? 'Hodnotenie bolo upravené.' : 'Ďakujeme za hodnotenie!');

        return $this->redirect($this->url('review.index', ['recipe_id' => $review->getRecipeId()]));
    }

    public function delete(Request $request): Response
    {
        $review = $this->findReview((int)$request->post('id'));
        $recipeId = $review->getRecipeId();
        $review->delete();
        $this->flash('Hodnotenie bolo zmazané.');

        return $this->redirect($this->url('review.index', ['recipe_id' => $recipeId]));
    }

    // ------------------------------------------------------------------ oprávnenia

    private function canManage(Review $review): bool
    {
        return $this->isAdmin() || $review->isOwnedBy($this->userId());
    }

    /**
     * Pre authorize(): neexistujúce hodnotenie prepustíme ďalej, aby akcia vrátila 404 (nie 403).
     */
    private function canManageId(int $id): bool
    {
        $review = Review::getOne($id);
        return $review === null || $this->canManage($review);
    }

    private function findReview(int $id): Review
    {
        $review = Review::getOne($id);
        if ($review === null) {
            throw new HttpException(404, 'Hodnotenie sa nenašlo.');
        }
        if (!$this->canManage($review)) {
            throw new HttpException(403);
        }
        return $review;
    }
}
