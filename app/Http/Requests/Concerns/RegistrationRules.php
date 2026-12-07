<?php

namespace App\Http\Requests\Concerns;

/**
 * Общие правила для регистрации (/register) и заявки волонтёра (/volunteer),
 * чтобы не дублировать проверки email и телефона.
 */
trait RegistrationRules
{
    protected function emailRules(): array
    {
        return ['required', 'string', 'email', 'max:255'];
    }

    protected function phoneRules(): array
    {
        // Допускаем +7 (701) 123-45-67, 87011234567, 7 701 123 45 67, +77011234567
        return ['required', 'string', 'max:30', 'regex:/^\s*(\+?7|8)[\s\-\(\)]*(\d[\s\-\(\)]*){10}$/'];
    }

    protected function fullNameRules(): array
    {
        return ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\-]+(\s+[\pL\-]+)+$/u'];
    }

    protected function prepareRegistrationInput(): void
    {
        if ($this->has('email')) {
            $this->merge(['email' => mb_strtolower(trim((string) $this->input('email')))]);
        }
    }

    protected function registrationMessages(): array
    {
        return [
            'phone.regex' => 'Укажите номер в формате +7 (701) 123-45-67.',
            'name.regex' => 'Укажите имя и фамилию буквами (минимум два слова).',
            'full_name.regex' => 'Укажите имя и фамилию буквами (минимум два слова).',
        ];
    }
}
