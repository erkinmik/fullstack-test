<?php

namespace App\Validation;

final class EmailRules
{
    public function email_check(string $value, ?string &$error = null): bool
    {
        $value = trim($value);

        if ($value === '') {
            $error = 'Email обязателен';
            return false;
        }

        if (strlen($value) > 254) {
            $error = 'Email слишком длинный';
            return false;
        }

        if (filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $error = 'Email некорректный';
            return false;
        }

        return true;
    }
}

