@extends('layouts.app')

@section('title', 'Шаг 2 - Образ жизни')

@section('styles')
<style>
    .calculator-page {
        max-width: 600px;
        margin: var(--spacing-2xl) auto;
    }

    .form-card {
        background-color: var(--color-dark-gray);
        border: 1px solid var(--color-gray);
        padding: var(--spacing-2xl);
        margin-bottom: var(--spacing-xl);
    }

    .form-actions {
        display: flex;
        gap: var(--spacing-lg);
        justify-content: space-between;
    }

    .form-actions button {
        flex: 1;
    }

    .error {
        color: var(--color-red);
        font-size: 12px;
        margin-top: var(--spacing-sm);
    }
</style>
@endsection

@section('content')
<div class="calculator-page">
    @include('components.step-indicator', ['steps' => ['Основная информация','Образ жизни','Здоровье','Финиш'], 'current' => 2])

    <form method="POST" action="{{ route('calculator.store-step2') }}" class="form-card">
        @csrf

        <h3>Шаг 2: Образ жизни</h3>

        <!-- Курение -->
        <x-form.select label="Курение" name="smoking" :options="[
            '' => '-- Выберите --',
            'non_smoker' => 'Никогда не курил',
            'former_smoker' => 'Бросил более 10 лет назад',
            '1_to_5_cigarettes' => '1-5 сигарет в день',
            '5_to_10_cigarettes' => '5-10 сигарет в день',
            '10_to_20_cigarettes' => '10-20 сигарет в день',
            '20_plus_cigarettes' => 'Более 20 сигарет в день'
        ]" :value="$data['smoking'] ?? ''" required />

        <!-- Алкоголь -->
        <x-form.select label="Алкоголь" name="alcohol" :options="[
            '' => '-- Выберите --',
            'non_drinker' => 'Не употребляю',
            'rare' => 'Редко (менее 1 раза в месяц)',
            'moderate_monthly' => 'Несколько раз в месяц',
            'moderate_weekly' => 'Несколько раз в неделю',
            'heavy_weekly' => 'Каждый день'
        ]" :value="$data['alcohol'] ?? ''" required />

        <!-- Физическая активность -->
        <x-form.select label="Физическая активность" name="activity" :options="[
            '' => '-- Выберите --',
            'sedentary' => 'Отсутствует',
            'light' => 'Прогулки',
            'moderate' => 'Спорт 1-2 раза в неделю',
            'regular' => 'Спорт 3+ раз в неделю'
        ]" :value="$data['activity'] ?? ''" required />

        <!-- Род деятельности -->
        <x-form.select label="Род деятельности" name="occupation" :options="[
            '' => '-- Выберите --',
            'office' => 'Офисная работа',
            'physical' => 'Физический труд',
            'heavy_industry' => 'Тяжелое производство',
            'hazardous' => 'Вредное производство',
            'night_shifts' => 'Ночные смены'
        ]" :value="$data['occupation'] ?? ''" required />

        <!-- Сон -->
        <x-form.input label="Среднее количество часов сна в сутки" name="sleep" type="number" :value="$data['sleep'] ?? '7'" min="3" max="12" required />

        <!-- Питание -->
        <x-form.select label="Качество питания" name="diet" :options="[
            '' => '-- Выберите --',
            'unhealthy' => 'Нездоровое (фаст-фуд, сладкое)',
            'mixed' => 'Смешанное',
            'healthy' => 'Здоровое (овощи, фрукты)'
        ]" :value="$data['diet'] ?? ''" required />

        <!-- Actions -->
        <div class="form-actions" style="margin-top: var(--spacing-xl);">
            <a href="{{ route('calculator.step1') }}" class="btn" style="flex: 1; text-align: center; display: flex; align-items: center; justify-content: center;">
                Назад
            </a>
            <button type="submit" style="flex: 1;">Далее</button>
        </div>
    </form>
</div>
@endsection
