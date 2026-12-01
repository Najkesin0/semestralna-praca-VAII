<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Jeden krok postupu prípravy receptu (N:1 k Recipe).
 */
class Step extends Model
{
    protected static ?string $tableName = 'steps';

    protected ?int $id = null;
    protected ?int $recipe_id = null;
    protected ?int $position = 0;
    protected ?string $title = null;
    protected ?string $description = null;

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

    public function getTitle(): ?string
    {
        return $this->title;
    }

    public function setTitle(?string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
}
