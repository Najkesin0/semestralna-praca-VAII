<?php

namespace App\Auth;

use App\Models\User;
use Framework\Core\IIdentity;

/**
 * Identita prihláseného používateľa uložená v session.
 * Ukladáme len jednoduché hodnoty (nie celý model), aby sa dala bezpečne serializovať.
 */
class UserIdentity implements IIdentity
{
    private string $role = User::ROLE_USER;

    public function __construct(
        private int $id,
        private string $username,
        private string $name,
        string $role = User::ROLE_USER
    ) {
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === User::ROLE_ADMIN;
    }

    /**
     * Iniciály pre avatar v hlavičke, napr. „Martina Kováčová“ → „MK“.
     */
    public function getInitials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }
        return $initials !== '' ? $initials : '?';
    }

    /**
     * Krstné meno do hlavičky („Martina“).
     */
    public function getFirstName(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];
        return $parts[0] ?? $this->name;
    }
}
