<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalculatorStep1Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'age' => 'required|integer|min:18|max:120',
            'gender' => 'required|in:male,female',
            'country' => 'required|string'
        ];
    }

    public function messages(): array
    {
        return [
            'age.required' => 'Возраст обязателен',
            'age.integer' => 'Возраст должен быть числом',
            'age.min' => 'Возраст должен быть не менее 18 лет',
            'age.max' => 'Возраст должен быть не более 120 лет',
            'gender.required' => 'Пол обязателен',
            'gender.in' => 'Выберите мужской или женский пол',
            'country.required' => 'Страна обязательна'
        ];
    }
}
