<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    /**
     * Cek syarat keamanan kata sandi:
     * minimal 12 karakter, 1 huruf kapital, 1 huruf nonkapital, 1 angka, dan 1 karakter spesial.
     *
     * @return array<int, string>
     */
    public static function errorsFor(string $password): array
    {
        $errors = [];

        if (mb_strlen($password) < 12) {
            $errors[] = 'minimal 12 karakter';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'minimal 1 huruf kapital (A-Z)';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'minimal 1 huruf nonkapital (a-z)';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'minimal 1 angka (0-9)';
        }
        if (!preg_match('/[^A-Za-z0-9\s]/', $password)) {
            $errors[] = 'minimal 1 karakter spesial (contoh: !@#$%^&*)';
        }

        return $errors;
    }

    public static function isStrong(string $password): bool
    {
        return empty(self::errorsFor($password));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $errors = self::errorsFor((string) $value);

        if (!empty($errors)) {
            $fail('Kata sandi belum memenuhi syarat: ' . implode(', ', $errors) . '.');
        }
    }
}
