@extends('layouts.app')

@section('title', 'Шаг 1 - Основная информация')

@section('styles')
<style>
    .calculator-page {
        max-width: 600px;
        margin: var(--spacing-2xl) auto;
    }

    .step-progress {
        margin-bottom: var(--spacing-2xl);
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
    @include('components.step-indicator', ['steps' => ['Основная информация','Образ жизни','Здоровье','Финиш'], 'current' => 1])

    <form method="POST" action="{{ route('calculator.store-step1') }}" class="form-card">
        @csrf

        <h3>Шаг 1: Основная информация</h3>

        <!-- Возраст -->
        <x-form.input label="Ваш возраст" name="age" type="number" :value="$data['age'] ?? ''" min="18" max="120" placeholder="Введите ваш возраст" required />


        <!-- Пол -->
        <div class="form-group">
            <label>Ваш пол</label>
            <div class="radio-group">
                <div class="radio-item">
                    <input 
                        type="radio" 
                        id="male" 
                        name="gender" 
                        value="male"
                        {{ old('gender', $data['gender'] ?? '') === 'male' ? 'checked' : '' }}
                        required
                    >
                    <label for="male" style="margin: 0; cursor: pointer;">Мужской</label>
                </div>
                <div class="radio-item">
                    <input 
                        type="radio" 
                        id="female" 
                        name="gender" 
                        value="female"
                        {{ old('gender', $data['gender'] ?? '') === 'female' ? 'checked' : '' }}
                        required
                    >
                    <label for="female" style="margin: 0; cursor: pointer;">Женский</label>
                </div>
            </div>
            @if($errors->has('gender'))
                <div class="error">{{ $errors->first('gender') }}</div>
            @endif
        </div>

        <!-- Страна -->
        <x-form.select label="Страна проживания" name="country" :options="['' => '-- Выберите страну --'] + $countries" :value="$data['country'] ?? ''" required />


        <!-- Actions -->
        <div class="form-actions" style="margin-top: var(--spacing-xl);">
            <a href="{{ route('welcome') }}" class="btn" style="flex: 1; text-align: center; display: flex; align-items: center; justify-content: center;">
                Отмена
            </a>
            <button type="submit" style="flex: 1;">Далее</button>
        </div>
    </form>
</div>
@endsection
