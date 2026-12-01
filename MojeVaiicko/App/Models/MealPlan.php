<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Položka týždenného plánu: recept v konkrétny deň a jedlo dňa (raňajky / obed / večera).
 */
class MealPlan extends Model
{
    protected static ?string $tableName = 'meal_plans';

    public const MEAL_TYPES = ['ranajky', 'obed', 'vecera'];

    protected ?int $id = null;
    protected ?int $user_id = null;
    protected ?int $recipe_id = null;
    protected ?string $plan_date = null;
    protected ?string $meal_type = null;
    protected ?int $servings = 2;
    protected ?string $created_at = null;

    /**
     * Položky plánu používateľa v rozsahu dátumov (vrátane).
     *
     * @return MealPlan[]
     */
    public static function forRange(int $userId, string $from, string $to): array
    {
        return self::getAll(
            '`user_id` = ? AND `plan_date` BETWEEN ? AND ?',
            [$userId, $from, $to],
            '`plan_date` ASC, FIELD(`meal_type`, \'ranajky\', \'obed\', \'vecera\')'
        );
    }

    public static function findSlot(int $userId, string $date, string $mealType): ?MealPlan
    {
        $found = self::getAll(
            '`user_id` = ? AND `plan_date` = ? AND `meal_type` = ?',
            [$userId, $date, $mealType],
            null,
            1
        );
        return $found[0] ?? null;
    }

    public function getRecipe(): ?Recipe
    {
        return $this->getOneRelated(Recipe::class, 'recipe_id');
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): ?int
    {
        return $this->user_id;
    }

    public function setUserId(?int $user_id): void
    {
        $this->user_id = $user_id;
    }

    public function getRecipeId(): ?int
    {
        return $this->recipe_id;
    }

    public function setRecipeId(?int $recipe_id): void
    {
        $this->recipe_id = $recipe_id;
    }

    public function getPlanDate(): ?string
    {
        return $this->plan_date;
    }

    public function setPlanDate(?string $plan_date): void
    {
        $this->plan_date = $plan_date;
    }

    public function getMealType(): ?string
    {
        return $this->meal_type;
    }

    public function setMealType(?string $meal_type): void
    {
        $this->meal_type = $meal_type;
    }

    public function getServings(): int
    {
        return $this->servings ?? 2;
    }

    public function setServings(int $servings): void
    {
        $this->servings = $servings;
    }
}
