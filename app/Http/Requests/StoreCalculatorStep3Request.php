<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalculatorStep3Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'height' => 'required|numeric|min:130|max:230',
            'weight' => 'required|numeric|min:30|max:300',
            'hypertension' => 'required|in:no,controlled,uncontrolled',
            'diabetes' => 'required|in:no,controlled,uncontrolled',
            'heredity' => 'required|in:no_issues,one_parent,both_parents'
        ];
    }

    public function messages(): array
    {
        return [
            'height.required' => 'Рост обязателен',
            'height.numeric' => 'Рост должен быть числом',
            'height.min' => 'Рост должен быть не менее 130 см',
            'height.max' => 'Рост должен быть не более 230 см',
            'weight.required' => 'Вес обязателен',
            'weight.numeric' => 'Вес должен быть числом',
            'weight.min' => 'Вес должен быть не менее 30 кг',
            'weight.max' => 'Вес должен быть не более 300 кг',
            'hypertension.required' => 'Гипертония обязательна',
            'diabetes.required' => 'Диабет обязателен',
            'heredity.required' => 'Наследственность обязательна'
        ];
    }
}
