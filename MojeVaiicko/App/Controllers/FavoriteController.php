<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Models\Favorite;
use App\Models\Recipe;
use App\Services\PlanService;
use App\Services\RecipeQuery;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Obľúbené recepty prihláseného používateľa.
 */
class FavoriteController extends AppController
{
    /**
     * Obľúbené má každý prihlásený používateľ len svoje (dotazy sú vždy obmedzené na jeho user_id).
     * Zmena (toggle) je povolená len metódou POST.
     */
    protected function authorizeAction(Request $request, string $action): bool
    {
        return match ($action) {
            'index' => $this->requireLogin($request),
            'toggle' => $this->requireLogin($request) && $request->isPost(),
            default => false,
        };
    }

    /**
     * Obrazovka „Obľúbené“ – rovnaký zoznam ako Recepty, len s uloženými receptami.
     */
    public function index(Request $request): Response
    {
        $query = RecipeQuery::fromRequest($request)
            ->scope('`id` IN (SELECT `recipe_id` FROM `favorites` WHERE `user_id` = ?)', [$this->userId()]);
        $recipes = $query->results();

        return $this->html([
            'query' => $query,
            'recipes' => $recipes,
            'total' => $query->total(),
            'pageCount' => $query->pageCount(),
            'categoryCounts' => $query->categoryCounts(),
            'favoriteIds' => Favorite::recipeIdsForUser($this->userId()),
            'plannedIds' => PlanService::recipeIdsInWeek($this->userId()),
        ]);
    }

    /**
     * Pridá / odoberie recept z obľúbených. Pri AJAX požiadavke vráti JSON, inak presmeruje späť.
     */
    public function toggle(Request $request): Response
    {
        $recipe = $request->isPost() ? Recipe::getOne((int)$request->post('recipe_id')) : null;
        if ($recipe === null) {
            return $request->isAjax()
                ? $this->json(['ok' => false, 'error' => 'Recept neexistuje.'])
                : $this->redirect($this->url('recipe.index'));
        }

        $favorite = Favorite::findFor($this->userId(), $recipe->getId());
        if ($favorite !== null) {
            $favorite->delete();
            $isFavorite = false;
        } else {
            $favorite = new Favorite();
            $favorite->setUserId($this->userId());
            $favorite->setRecipeId($recipe->getId());
            $favorite->setCreatedAt(date('Y-m-d H:i:s'));
            $favorite->save();
            $isFavorite = true;
        }

        if ($request->isAjax()) {
            return $this->json([
                'ok' => true,
                'favorite' => $isFavorite,
                'count' => Favorite::getCount('`user_id` = ?', [$this->userId()]),
            ]);
        }

        $this->flash($isFavorite ? 'Recept si uložil(a) medzi obľúbené.' : 'Recept bol odobraný z obľúbených.');
        return $this->redirectBack($request, $this->url('recipe.show', ['id' => $recipe->getId()]));
    }
}
