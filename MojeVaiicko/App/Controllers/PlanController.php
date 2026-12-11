<?php

namespace App\Controllers;

use App\Core\AppController;
use App\Helpers\Ui;
use App\Models\Favorite;
use App\Models\MealPlan;
use App\Models\Recipe;
use App\Models\User;
use App\Services\PlanService;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

/**
 * Obrazovka „Môj plán“ – týždenný plán jedál a automatický nákupný zoznam.
 */
class PlanController extends AppController
{
    /**
     * Plán vidí a mení len jeho vlastník. Všetky zmeny len metódou POST;
     * pri odstránení položky sa navyše overí, že patrí prihlásenému používateľovi.
     */
    protected function authorizeAction(Request $request, string $action): bool
    {
        if (!$this->requireLogin($request)) {
            return false;
        }
        return match ($action) {
            'index' => true,
            'add', 'servings', 'clear' => $request->isPost(),
            'remove' => $request->isPost() && $this->ownsEntry((int)$request->post('id')),
            default => false,
        };
    }

    private function ownsEntry(int $id): bool
    {
        $entry = MealPlan::getOne($id);
        return $entry === null || $entry->getUserId() === $this->userId();
    }

    public function index(Request $request): Response
    {
        $monday = $this->requestedMonday((string)$request->get('week'));
        $sunday = $monday->modify('+6 days');
        $entries = MealPlan::forRange($this->userId(), $monday->format('Y-m-d'), $sunday->format('Y-m-d'));

        $userModel = User::getOne($this->userId());
        $favoriteIds = Favorite::recipeIdsForUser($this->userId());

        return $this->html([
            'monday' => $monday,
            'thisMonday' => Ui::mondayOf('today'),
            'grid' => PlanService::grid($monday, $entries),
            'entries' => $entries,
            'portions' => array_sum(array_map(fn(MealPlan $e) => $e->getServings(), $entries)),
            'shopping' => PlanService::shoppingList($entries),
            'tip' => PlanService::sharedIngredientTip($entries),
            'planServings' => $userModel?->getPlanServings() ?? 2,
            'allRecipes' => Recipe::getAll(null, [], '`title` ASC'),
            'favoriteIds' => $favoriteIds,
            'highlight' => (int)$request->get('highlight'),
        ]);
    }

    /**
     * Pridá recept do plánu (ak je políčko obsadené, nahradí ho).
     */
    public function add(Request $request): Response
    {
        if (!$request->isPost()) {
            return $this->redirect($this->url('plan.index'));
        }

        $recipe = Recipe::getOne((int)$request->post('recipe_id'));
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', (string)$request->post('date'));
        $mealType = (string)$request->post('meal_type');
        $servings = (int)$request->post('servings');

        if ($recipe === null || $date === false || !in_array($mealType, MealPlan::MEAL_TYPES, true)
            || $servings < 1 || $servings > 20) {
            $message = 'Recept sa nepodarilo pridať do plánu – skontroluj deň, jedlo a počet porcií.';
            if ($request->isAjax()) {
                return $this->json(['ok' => false, 'message' => $message])->setStatusCode(422);
            }
            $this->flash($message, 'danger');
            return $this->redirectBack($request, $this->url('plan.index'));
        }

        $entry = MealPlan::findSlot($this->userId(), $date->format('Y-m-d'), $mealType);
        $replaced = $entry !== null && $entry->getRecipeId() !== $recipe->getId();
        if ($entry === null) {
            $entry = new MealPlan();
            $entry->setUserId($this->userId());
            $entry->setPlanDate($date->format('Y-m-d'));
            $entry->setMealType($mealType);
        }
        $entry->setRecipeId($recipe->getId());
        $entry->setServings($servings);
        $entry->save();

        $when = Ui::dayName($date) . ' ' . $date->format('j. n.') . ' · ' . mb_strtolower(Ui::MEAL_LABELS[$mealType]);
        $message = ($replaced ? 'Jedlo v pláne bolo nahradené: ' : 'Pridané do plánu: ') . $recipe->getTitle() . ' (' . $when . ').';
        if ($request->isAjax()) {
            return $this->json(['ok' => true, 'message' => $message, 'id' => $entry->getId()]);
        }
        $this->flash($message);

        return $this->redirectBack($request, $this->url('plan.index', ['week' => $date->format('Y-m-d')]));
    }

    /**
     * Odstráni jedlo z plánu.
     */
    public function remove(Request $request): Response
    {
        $entry = $request->isPost() ? MealPlan::getOne((int)$request->post('id')) : null;
        $week = null;
        if ($entry !== null && $entry->getUserId() === $this->userId()) {
            $week = $entry->getPlanDate();
            $entry->delete();
            if ($request->isAjax()) {
                return $this->json(['ok' => true, 'message' => 'Jedlo bolo odstránené z plánu.']);
            }
            $this->flash('Jedlo bolo odstránené z plánu.');
        } elseif ($request->isAjax()) {
            return $this->json(['ok' => false, 'message' => 'Toto jedlo už v pláne nie je.'])->setStatusCode(404);
        }
        return $this->redirect($this->url('plan.index', $week ? ['week' => $week] : []));
    }

    /**
     * Zmení počet osôb – nové jedlá aj všetky jedlá v zobrazenom týždni budú pre tento počet porcií.
     */
    public function servings(Request $request): Response
    {
        $monday = $this->requestedMonday((string)$request->value('week'));
        $servings = (int)$request->post('servings');
        if ($request->isPost() && $servings >= 1 && $servings <= 10) {
            $userModel = User::getOne($this->userId());
            $userModel->setPlanServings($servings);
            $userModel->save();

            $entries = MealPlan::forRange($this->userId(), $monday->format('Y-m-d'), $monday->modify('+6 days')->format('Y-m-d'));
            foreach ($entries as $entry) {
                $entry->setServings($servings);
                $entry->save();
            }
            $this->flash('Plán je teraz pre ' . $servings . ' ' . Ui::plural($servings, 'osobu', 'osoby', 'osôb') . '. Nákupný zoznam sme prepočítali.');
        }
        return $this->redirect($this->url('plan.index', ['week' => $monday->format('Y-m-d')]));
    }

    /**
     * Vymaže všetky jedlá v zobrazenom týždni.
     */
    public function clear(Request $request): Response
    {
        $monday = $this->requestedMonday((string)$request->value('week'));
        if ($request->isPost()) {
            $entries = MealPlan::forRange($this->userId(), $monday->format('Y-m-d'), $monday->modify('+6 days')->format('Y-m-d'));
            foreach ($entries as $entry) {
                $entry->delete();
            }
            $this->flash('Týždeň bol vyčistený.');
        }
        return $this->redirect($this->url('plan.index', ['week' => $monday->format('Y-m-d')]));
    }

    private function requestedMonday(string $week): \DateTimeImmutable
    {
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $week);
        return Ui::mondayOf($date !== false ? $date->format('Y-m-d') : 'today');
    }
}
