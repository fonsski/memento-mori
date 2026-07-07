@extends('layouts.app')

@section('title', 'Шаг 3 - Здоровье')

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

    .bmi-info {
        background-color: var(--color-gray);
        padding: var(--spacing-md);
        margin-top: var(--spacing-sm);
        font-size: 12px;
        opacity: 0.8;
    }
</style>
@endsection

@section('content')
<div class="calculator-page">
    @include('components.step-indicator', ['steps' => ['Основная информация','Образ жизни','Здоровье','Финиш'], 'current' => 3])

    <form method="POST" action="{{ route('calculator.store-step3') }}" class="form-card">
        @csrf

        <h3>Шаг 3: Здоровье</h3>

        <!-- Рост -->
        <x-form.input label="Рост (см)" name="height" type="number" :value="$data['height'] ?? '175'" step="0.1" min="130" max="230" required />

        <!-- Вес -->
        <x-form.input label="Вес (кг)" name="weight" type="number" :value="$data['weight'] ?? '75'" step="0.1" min="30" max="300" required />
        <div class="bmi-info">ВЕС и РОСТ используются для расчета BMI</div>

        <!-- Гипертония -->
        <x-form.select label="Гипертония (высокое давление)" name="hypertension" :options="[
            '' => '-- Выберите --',
            'no' => 'Нет',
            'controlled' => 'Контролируется лекарствами',
            'uncontrolled' => 'Не контролируется'
        ]" :value="$data['hypertension'] ?? ''" required />

        <!-- Диабет -->
        <x-form.select label="Сахарный диабет" name="diabetes" :options="[
            '' => '-- Выберите --',
            'no' => 'Нет',
            'controlled' => 'Контролируется',
            'uncontrolled' => 'Не контролируется'
        ]" :value="$data['diabetes'] ?? ''" required />

        <!-- Наследственность -->
        <x-form.select label="Наследственные заболевания" name="heredity" :options="[
            '' => '-- Выберите --',
            'no_issues' => 'Нет',
            'one_parent' => 'Один родитель умер до 60 лет',
            'both_parents' => 'Оба родителя умерли до 60 лет'
        ]" :value="$data['heredity'] ?? ''" required />

        <!-- Actions -->
        <div class="form-actions" style="margin-top: var(--spacing-xl);">
            <a href="{{ route('calculator.step2') }}" class="btn" style="flex: 1; text-align: center; display: flex; align-items: center; justify-content: center;">
                Назад
            </a>
            <button type="submit" style="flex: 1;">Далее</button>
        </div>
    </form>
</div>
@endsection
