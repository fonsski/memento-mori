<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalculatorStep4Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'marital' => 'required|in:single,married,divorced',
            'stress' => 'required|in:low,moderate,high',
            'education' => 'required|in:primary,secondary,higher,advanced',
            'financial' => 'required|in:poor,lower_middle,middle,upper_middle,high',
            'social' => 'required|in:isolated,low,moderate,high'
        ];
    }

    public function messages(): array
    {
        return [
            'marital.required' => 'Семейное положение обязательно',
            'stress.required' => 'Уровень стресса обязателен',
            'education.required' => 'Образование обязательно',
            'financial.required' => 'Финансовое положение обязательно',
            'social.required' => 'Социальная активность обязательна'
        ];
    }
}
