<?php

namespace App\Http;

final class CommentDeleteSession
{
    public const SESSION_KEY = 'comment_delete_tokens';

    /**
     * Сохранить токен удаления для id комментария
     *
     * @param mixed $commentId
     * @param string $plainToken
     * @return void
     */
    public static function remember($commentId, string $plainToken): void
    {
        $session = session();
        $bag = self::readBag($session);

        $bag[self::fieldKey($commentId)] = $plainToken;

        $session->set(self::SESSION_KEY, $bag);
    }

    /**
     * Токен из сессии для id комментария.
     *
     * @param mixed $commentId
     * @return string|null
     */
    public static function getPlainTokenFor($commentId): ?string
    {
        $session = session();
        $bag = self::readBag($session);

        $key = self::fieldKey($commentId);
        if (! empty($bag[$key]) && is_string($bag[$key])) {
            return $bag[$key];
        }

        if (isset($bag[$commentId]) && is_string($bag[$commentId])) {
            return $bag[$commentId];
        }

        return null;
    }

    /**
     * Убрать токен для id из сессии
     *
     * @param mixed $commentId
     * @return void
     */
    public static function forget($commentId): void
    {
        $session = session();
        $bag = self::readBag($session);

        $key = self::fieldKey($commentId);
        unset($bag[$key], $bag[$commentId]);

        $session->set(self::SESSION_KEY, $bag);
    }

    /**
     * Массив токенов из сессии или пустой массив
     *
     * @param mixed $session
     * @return array
     */
    private static function readBag($session): array
    {
        $raw = $session->get(self::SESSION_KEY);

        return is_array($raw) ? $raw : [];
    }

    /**
     * Ключ в мешке сессии для id
     *
     * @param mixed $commentId
     * @return string
     */
    private static function fieldKey($commentId): string
    {
        return 'id_' . $commentId;
    }
}
