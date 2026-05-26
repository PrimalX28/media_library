<?php

namespace App\Service;

use App\Contract\UserRepositoryInterface;

class UserValidator
{
    private UserRepositoryInterface $userRepo;

    public function __construct(
        UserRepositoryInterface $userRepo
    ) {
        $this->userRepo = $userRepo;
    }

    public function validate(
        array $data,
        array $rules
    ): array {

        $errors = [];

        foreach ($rules as $field => $fieldRules) {

            $value = trim($data[$field] ?? '');

            // required
            if (
                ($fieldRules['required'] ?? false)
                && empty($value)
            ) {
                $errors[$field] =
                    ucfirst($field) . ' is required';

                continue;
            }

            // skip remaining validation if empty
            if (empty($value)) {
                continue;
            }

            // min length
            if (
                isset($fieldRules['min'])
                && strlen($value) < $fieldRules['min']
            ) {
                $errors[$field] =
                    ucfirst($field)
                    . " must be at least "
                    . $fieldRules['min']
                    . " characters";
            }

            // max length
            if (
                isset($fieldRules['max'])
                && strlen($value) > $fieldRules['max']
            ) {
                $errors[$field] =
                    ucfirst($field)
                    . " cannot exceed "
                    . $fieldRules['max']
                    . " characters";
            }

            // email validation
            if (
                ($fieldRules['email'] ?? false)
                && !filter_var(
                    $value,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $errors[$field] =
                    'Invalid email format';
            }

            // unique email
            if (
                ($fieldRules['unique'] ?? false)
                && $this->userRepo->findByEmail($value)
            ) {
                $errors[$field] =
                    'Email already exists';
            }
        }

        return $errors;
    }
}