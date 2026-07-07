<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCalculatorStep2Request extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'smoking' => 'required|in:non_smoker,former_smoker,1_to_5_cigarettes,5_to_10_cigarettes,10_to_20_cigarettes,20_plus_cigarettes',
            'alcohol' => 'required|in:non_drinker,rare,moderate_monthly,moderate_weekly,heavy_weekly',
            'activity' => 'required|in:sedentary,light,moderate,regular',
            'occupation' => 'required|in:office,physical,heavy_industry,hazardous,night_shifts',
            'sleep' => 'required|integer|min:3|max:12',
            'diet' => 'required|in:unhealthy,mixed,healthy'
        ];
    }

    public function messages(): array
    {
        return [
            'smoking.required' => 'Курение обязательно',
            'alcohol.required' => 'Информация об алкоголе обязательна',
            'activity.required' => 'Физическая активность обязательна',
            'occupation.required' => 'Род деятельности обязателен',
            'sleep.required' => 'Количество часов сна обязательно',
            'sleep.min' => 'Минимум 3 часа сна',
            'sleep.max' => 'Максимум 12 часов сна',
            'diet.required' => 'Качество питания обязательно'
        ];
    }
}
