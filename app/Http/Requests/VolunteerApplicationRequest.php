<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\RegistrationRules;
use Illuminate\Foundation\Http\FormRequest;

class VolunteerApplicationRequest extends FormRequest
{
    use RegistrationRules;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->prepareRegistrationInput();
    }

    public function rules(): array
    {
        return [
            'full_name' => $this->fullNameRules(),
            'email' => $this->emailRules(),
            'phone' => $this->phoneRules(),
            'participation_format' => ['required', 'in:individual,team'],
            'team_name' => ['nullable', 'required_if:participation_format,team', 'string', 'max:100'],
            'direction_id' => ['required', 'integer', 'exists:directions,id'],
            'preferred_times' => ['required', 'array', 'min:1'],
            'preferred_times.*' => ['in:weekday_morning,weekday_evening,weekend'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            'website' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return $this->registrationMessages() + [
            'team_name.required_if' => 'Укажите название команды.',
            'preferred_times.required' => 'Выберите хотя бы один вариант удобного времени.',
            'consent.accepted' => 'Необходимо согласие на обработку персональных данных.',
        ];
    }
}
