<?php

namespace App\Security;

final class DeleteTokenGenerator
{
    /**
     * Пара plain-токена и sha256 для БД
     *
     * @return array
     */
    public static function generate(): array
    {
        $token = bin2hex(random_bytes(32));

        return [
            'token' => $token,
            'hash'  => hash('sha256', $token),
        ];
    }
}
