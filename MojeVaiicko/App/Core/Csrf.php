<?php

namespace App\Core;

/**
 * Ochrana pred útokom CSRF (Cross-Site Request Forgery).
 *
 * Každá session má náhodný token. Vkladá sa ako skryté pole do všetkých POST formulárov
 * a AppController::authorize() ho pri každej POST požiadavke overí. Cudzia stránka token nepozná,
 * takže nemôže v mene prihláseného používateľa odoslať formulár (napr. zmazať recept).
 */
class Csrf
{
    public const FIELD = '_csrf';
    private const SESSION_KEY = '_csrf_token';

    public static function token(): string
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_string($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
        }
        return $_SESSION[self::SESSION_KEY];
    }

    /**
     * Skryté pole do formulára: <?= \App\Core\Csrf::field() ?>
     */
    public static function field(): string
    {
        return '<input type="hidden" name="' . self::FIELD . '" value="' . self::token() . '">';
    }

    public static function isValid(?string $token): bool
    {
        $expected = $_SESSION[self::SESSION_KEY] ?? null;
        return is_string($expected) && is_string($token) && $token !== '' && hash_equals($expected, $token);
    }
}
