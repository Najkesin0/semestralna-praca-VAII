<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Používateľ aplikácie. Recepty, obľúbené a plán jedál sú naviazané cez user_id.
 */
class User extends Model
{
    protected static ?string $tableName = 'users';

    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';
    public const ROLES = [self::ROLE_USER => 'Používateľ', self::ROLE_ADMIN => 'Administrátor'];

    protected ?int $id = null;
    protected ?string $username = null;
    protected ?string $name = null;
    protected ?string $password_hash = null;
    protected ?string $role = self::ROLE_USER;
    protected ?int $plan_servings = 2;
    protected ?string $created_at = null;

    public static function findByUsername(string $username): ?User
    {
        $users = self::getAll('`username` = ?', [$username], null, 1);
        return $users[0] ?? null;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): void
    {
        $this->username = $username;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getPasswordHash(): ?string
    {
        return $this->password_hash;
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function getRole(): string
    {
        return $this->role ?? self::ROLE_USER;
    }

    public function setRole(string $role): void
    {
        $this->role = array_key_exists($role, self::ROLES) ? $role : self::ROLE_USER;
    }

    public function isAdmin(): bool
    {
        return $this->getRole() === self::ROLE_ADMIN;
    }

    public function getPlanServings(): int
    {
        return $this->plan_servings ?? 2;
    }

    public function setPlanServings(int $servings): void
    {
        $this->plan_servings = $servings;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at;
    }

    public function setCreatedAt(?string $created_at): void
    {
        $this->created_at = $created_at;
    }
}
