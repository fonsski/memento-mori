@extends('layouts.app')

@section('title', 'Memento Mori - Главная')

@section('styles')
<style>
    .welcome {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        min-height: calc(100vh - 200px);
        text-align: center;
        padding: var(--spacing-2xl) 0;
    }

    .welcome-logo {
        font-size: 120px;
        margin-bottom: var(--spacing-2xl);
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }

    .welcome-tagline {
        font-family: var(--font-serif-headers);
        font-size: 28px;
        max-width: 600px;
        margin: 0 auto var(--spacing-2xl);
        line-height: 1.6;
        opacity: 0.9;
    }

    .welcome-description {
        font-size: 14px;
        opacity: 0.7;
        margin-bottom: var(--spacing-xl);
        max-width: 600px;
    }

    .welcome-button {
        margin-top: var(--spacing-lg);
        padding: var(--spacing-lg) var(--spacing-2xl);
        font-size: 16px;
    }

    .welcome-button:hover {
        transform: scale(1.05);
    }
</style>
@endsection

@section('content')
<div class="welcome">
    <div class="welcome-logo">⚰️</div>
    
    <div class="welcome-tagline">
        Каждый прожитый день приближает конец.
        <br>
        Узнай, сколько осталось по статистике.
    </div>
    
    <div class="welcome-description">
        Научная оценка ожидаемой продолжительности жизни на основе официальной статистики 
        и 15+ факторов риска из исследований Lancet, CDC, WHO и Framingham Heart Study.
    </div>
    
    <a href="{{ route('calculator.step1') }}" class="btn welcome-button">
        Начать расчет
    </a>
</div>
@endsection
