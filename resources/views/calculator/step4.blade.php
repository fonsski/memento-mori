@extends('layouts.app')

@section('title', 'Шаг 4 - Финал')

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
</style>
@endsection

@section('content')
<div class="calculator-page">
    @include('components.step-indicator', ['steps' => ['Основная информация','Образ жизни','Здоровье','Финиш'], 'current' => 4])

    <form method="POST" action="{{ route('calculator.store-step4') }}" class="form-card">
        @csrf

        <h3>Шаг 4: Социальные факторы</h3>

        <!-- Семейное положение -->
        <x-form.select label="Семейное положение" name="marital" :options="[
            '' => '-- Выберите --',
            'single' => 'Холост/Не замужем',
            'married' => 'Женат/Замужем',
            'divorced' => 'Разведен/Разведена'
        ]" :value="$data['marital'] ?? ''" required />

        <!-- Стресс -->
        <x-form.select label="Уровень стресса" name="stress" :options="[
            '' => '-- Выберите --',
            'low' => 'Низкий',
            'moderate' => 'Умеренный',
            'high' => 'Высокий'
        ]" :value="$data['stress'] ?? ''" required />

        <!-- Образование -->
        <x-form.select label="Образование" name="education" :options="[
            '' => '-- Выберите --',
            'primary' => 'Начальное',
            'secondary' => 'Среднее',
            'higher' => 'Высшее',
            'advanced' => 'Postgraduate'
        ]" :value="$data['education'] ?? ''" required />

        <!-- Финансовое положение -->
        <x-form.select label="Финансовое положение" name="financial" :options="[
            '' => '-- Выберите --',
            'poor' => 'Низкий доход',
            'lower_middle' => 'Ниже среднего',
            'middle' => 'Средний доход',
            'upper_middle' => 'Выше среднего',
            'high' => 'Высокий доход'
        ]" :value="$data['financial'] ?? ''" required />

        <!-- Социальная активность -->
        <x-form.select label="Социальная активность" name="social" :options="[
            '' => '-- Выберите --',
            'isolated' => 'Социально изолирован',
            'low' => 'Низкая',
            'moderate' => 'Умеренная',
            'high' => 'Высокая'
        ]" :value="$data['social'] ?? ''" required />

        <!-- Actions -->
        <div class="form-actions" style="margin-top: var(--spacing-xl);">
            <a href="{{ route('calculator.step3') }}" class="btn" style="flex: 1; text-align: center; display: flex; align-items: center; justify-content: center;">
                Назад
            </a>
            <button type="submit" style="flex: 1;">Рассчитать</button>
        </div>
    </form>
</div>
@endsection
