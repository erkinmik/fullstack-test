<?php

namespace App\Validation;

final class CommentRules
{
    /**
     * Проверяет дату формата "ДД.ММ.ГГГГ ЧЧ:ММ"
     */
    public function user_date(string $value, ?string &$error = null): bool
    {
        $value = trim($value);

        if ($value === '') {
            $error = 'Дата обязательна';

            return false;
        }

        if (! preg_match('/^\d{2}\.\d{2}\.\d{4}\s+\d{2}:\d{2}$/', $value)) {
            $error = 'Дата должна быть в формате ДД.ММ.ГГГГ ЧЧ:ММ';

            return false;
        }

        $dateTime = \DateTime::createFromFormat('d.m.Y H:i', $value);
        if (! $dateTime || $dateTime->format('d.m.Y H:i') !== $value) {
            $error = 'Некорректная дата';

            return false;
        }

        return true;
    }
}
