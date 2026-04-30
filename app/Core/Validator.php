<?php

declare(strict_types=1);

namespace App\Core;

class Validator
{
    public static function validate(array $data, array $rules): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? null;
            $fieldRules = is_array($ruleSet) ? $ruleSet : explode('|', (string) $ruleSet);

            foreach ($fieldRules as $rule) {
                [$name, $param] = array_pad(explode(':', $rule, 2), 2, null);

                $isEmpty = $value === null || $value === '';

                if ($name === 'required' && $isEmpty) {
                    $errors[$field][] = 'Ce champ est obligatoire.';
                    continue;
                }

                if ($isEmpty) {
                    continue;
                }

                if ($name === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field][] = 'Adresse email invalide.';
                }

                if ($name === 'max' && mb_strlen((string) $value) > (int) $param) {
                    $errors[$field][] = sprintf('Maximum %d caractères.', (int) $param);
                }

                if ($name === 'min' && mb_strlen((string) $value) < (int) $param) {
                    $errors[$field][] = sprintf('Minimum %d caractères.', (int) $param);
                }

                if ($name === 'in' && $param !== null) {
                    $allowed = explode(',', $param);
                    if (!in_array((string) $value, $allowed, true)) {
                        $errors[$field][] = 'Valeur non autorisée.';
                    }
                }

                if ($name === 'integer' && filter_var($value, FILTER_VALIDATE_INT) === false) {
                    $errors[$field][] = 'Valeur entière attendue.';
                }

                if ($name === 'date' && strtotime((string) $value) === false) {
                    $errors[$field][] = 'Date invalide.';
                }
            }
        }

        return [
            'valid' => empty($errors),
            'errors' => $errors,
        ];
    }
}
