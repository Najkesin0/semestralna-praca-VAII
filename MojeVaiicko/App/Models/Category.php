<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Kategória receptov (Raňajky, Obed, …). Vzťah 1:N – jedna kategória obsahuje viac receptov.
 * Kategórie spravuje administrátor (stránka Správa).
 */
class Category extends Model
{
    protected static ?string $tableName = 'categories';

    public const NAME_MIN = 2;
    public const NAME_MAX = 50;

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?int $position = 0;
    protected ?string $created_at = null;

    /**
     * Všetky kategórie v poradí, v akom sa zobrazujú v menu a vo formulároch.
     *
     * @return Category[]
     */
    public static function ordered(): array
    {
        return self::getAll(null, [], '`position` ASC, `name` ASC');
    }

    public static function findByName(string $name, ?int $exceptId = null): ?Category
    {
        $found = self::getAll('LOWER(`name`) = LOWER(?) AND `id` <> ?', [$name, (int)$exceptId], null, 1);
        return $found[0] ?? null;
    }

    public function getRecipeCount(): int
    {
        return Recipe::getCount('`category_id` = ?', [$this->id]);
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getPosition(): int
    {
        return $this->position ?? 0;
    }

    public function setPosition(int $position): void
    {
        $this->position = $position;
    }

    public function setCreatedAt(?string $created_at): void
    {
        $this->created_at = $created_at;
    }
}
