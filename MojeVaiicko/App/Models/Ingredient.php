<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Ingrediencia receptu (N:1 k Recipe). Množstvo NULL znamená „podľa chuti“.
 */
class Ingredient extends Model
{
    protected static ?string $tableName = 'ingredients';

    protected ?int $id = null;
    protected ?int $recipe_id = null;
    protected ?int $position = 0;
    protected ?float $amount = null;
    protected ?string $unit = '';
    protected ?string $name = null;
    protected ?string $shop_category = 'ine';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getRecipeId(): ?int
    {
        return $this->recipe_id;
    }

    public function setRecipeId(?int $recipe_id): void
    {
        $this->recipe_id = $recipe_id;
    }

    public function getPosition(): int
    {
        return $this->position ?? 0;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    public function getAmount(): ?float
    {
        return $this->amount;
    }

    public function setAmount(?float $amount): void
    {
        $this->amount = $amount;
    }

    public function getUnit(): string
    {
        return $this->unit ?? '';
    }

    public function setUnit(?string $unit): void
    {
        $this->unit = $unit ?? '';
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getShopCategory(): string
    {
        return $this->shop_category ?? 'ine';
    }

    public function setShopCategory(?string $shop_category): void
    {
        $this->shop_category = $shop_category ?? 'ine';
    }
}
