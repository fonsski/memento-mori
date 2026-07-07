<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Memento Mori') - Калькулятор ожидаемой продолжительности жизни</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Spectral:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Global CSS Variables and Styles -->
    <style>
        :root {
            --color-black: #000000;
            --color-dark-gray: #1a1a1a;
            --color-gray: #2d2d2d;
            --color-light-gray: #b3b3b3;
            --color-white: #ffffff;
            --color-red: #ef5350;
            --color-green: #4caf50;
            --color-orange: #f57c00;

            --font-serif-headers: 'Cormorant Garamond', serif;
            --font-serif-body: 'Spectral', serif;
            --font-mono: 'JetBrains Mono', monospace;

            --spacing-xs: 4px;
            --spacing-sm: 8px;
            --spacing-md: 16px;
            --spacing-lg: 24px;
            --spacing-xl: 32px;
            --spacing-2xl: 48px;
            --spacing-3xl: 64px;

            --border-radius: 0;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            background-color: var(--color-black);
            color: var(--color-white);
            font-family: var(--font-serif-body);
            font-size: 16px;
            line-height: 1.6;
            letter-spacing: 0.5px;
        }

        /* Typography */
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-serif-headers);
            letter-spacing: 0.02em;
            margin-bottom: var(--spacing-lg);
        }

        h1 {
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
        }

        h2 {
            font-size: 36px;
            font-weight: 700;
            line-height: 1.2;
        }

        h3 {
            font-size: 24px;
            font-weight: 600;
            line-height: 1.3;
        }

        h4 {
            font-size: 20px;
            font-weight: 600;
        }

        h5 {
            font-size: 16px;
            font-weight: 600;
        }

        h6 {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        p {
            margin-bottom: var(--spacing-md);
        }

        /* Links */
        a {
            color: var(--color-white);
            text-decoration: none;
            border-bottom: 1px solid var(--color-light-gray);
            transition: var(--transition);
        }

        a:hover {
            border-bottom-color: var(--color-white);
        }

        /* Containers */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--spacing-lg);
        }

        /* Header */
        header {
            background-color: var(--color-black);
            border-bottom: 1px solid var(--color-gray);
            padding: var(--spacing-lg) 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-family: var(--font-serif-headers);
            font-size: 24px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
        }

        .nav {
            display: flex;
            gap: var(--spacing-xl);
        }

        .nav a {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        /* Main Content */
        main {
            min-height: calc(100vh - 200px);
        }

        /* Footer */
        footer {
            background-color: var(--color-dark-gray);
            border-top: 1px solid var(--color-gray);
            padding: var(--spacing-2xl) 0;
            margin-top: var(--spacing-3xl);
        }

        .footer-content {
            text-align: center;
            font-size: 12px;
            opacity: 0.7;
        }

        /* Buttons */
        button, .btn {
            background-color: var(--color-white);
            color: var(--color-black);
            border: 1px solid var(--color-white);
            padding: var(--spacing-md) var(--spacing-xl);
            font-family: var(--font-serif-body);
            font-size: 16px;
            cursor: pointer;
            transition: var(--transition);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        button:hover, .btn:hover {
            background-color: var(--color-black);
            color: var(--color-white);
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Form Styles */
        .form-group {
            margin-bottom: var(--spacing-lg);
        }

        label {
            display: block;
            margin-bottom: var(--spacing-sm);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.1em;
        }

        input[type="text"],
        input[type="number"],
        select,
        textarea {
            width: 100%;
            padding: var(--spacing-md);
            background-color: var(--color-gray);
            color: var(--color-white);
            border: 1px solid var(--color-light-gray);
            font-family: var(--font-serif-body);
            font-size: 16px;
            transition: var(--transition);
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: var(--color-white);
            background-color: var(--color-dark-gray);
        }

        /* Radio and Checkbox */
        input[type="radio"],
        input[type="checkbox"] {
            margin-right: var(--spacing-sm);
            cursor: pointer;
        }

        .radio-group, .checkbox-group {
            display: flex;
            flex-direction: column;
            gap: var(--spacing-md);
        }

        .radio-item, .checkbox-item {
            display: flex;
            align-items: center;
            padding: var(--spacing-md);
            background-color: var(--color-gray);
            border: 1px solid var(--color-light-gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .radio-item:hover, .checkbox-item:hover {
            background-color: var(--color-dark-gray);
            border-color: var(--color-white);
        }

        .radio-item input:checked + label,
        .checkbox-item input:checked + label {
            font-weight: 700;
        }

        /* Step Progress */
        .step-progress {
            display: flex;
            justify-content: space-between;
            margin-bottom: var(--spacing-2xl);
            position: relative;
        }

        .step-progress::before {
            content: '';
            position: absolute;
            top: 20px;
            left: 0;
            right: 0;
            height: 1px;
            background-color: var(--color-gray);
            z-index: 0;
        }

        .step {
            flex: 1;
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-number {
            width: 40px;
            height: 40px;
            background-color: var(--color-gray);
            border: 1px solid var(--color-light-gray);
            border-radius: 0;
            margin: 0 auto var(--spacing-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-mono);
            font-weight: 700;
            transition: var(--transition);
        }

        .step.active .step-number {
            background-color: var(--color-white);
            color: var(--color-black);
            border-color: var(--color-white);
        }

        .step.completed .step-number {
            background-color: var(--color-green);
            border-color: var(--color-green);
        }

        /* Result Display */
        .result-hero {
            text-align: center;
            padding: var(--spacing-3xl) var(--spacing-lg);
            background-color: var(--color-dark-gray);
            border: 1px solid var(--color-gray);
            margin-bottom: var(--spacing-2xl);
        }

        .result-number {
            font-family: var(--font-mono);
            font-size: 64px;
            font-weight: 700;
            margin-bottom: var(--spacing-md);
            color: var(--color-white);
        }

        .result-label {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            opacity: 0.8;
        }

        /* Risk Levels */
        .risk-low {
            border-left: 4px solid var(--color-green);
        }

        .risk-medium {
            border-left: 4px solid var(--color-orange);
        }

        .risk-high {
            border-left: 4px solid var(--color-red);
        }

        /* Utilities */
        .text-center {
            text-align: center;
        }

        .mt-lg {
            margin-top: var(--spacing-lg);
        }

        .mb-lg {
            margin-bottom: var(--spacing-lg);
        }

        .p-lg {
            padding: var(--spacing-lg);
        }

        /* Form/UX helpers */
        .error-message {
            color: var(--color-red);
            font-size: 12px;
            margin-top: var(--spacing-sm);
        }

        input.error, select.error, textarea.error {
            border-color: var(--color-red);
            box-shadow: 0 0 0 3px rgba(239,83,80,0.06);
        }

        .notification {
            display: none;
            position: fixed;
            top: var(--spacing-lg);
            right: var(--spacing-lg);
            z-index: 120;
            background-color: var(--color-dark-gray);
            border: 1px solid var(--color-gray);
            padding: var(--spacing-md);
            color: var(--color-white);
            min-width: 280px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.6);
        }

        .notification-success { border-left: 4px solid var(--color-green); }
        .notification-error { border-left: 4px solid var(--color-red); }

        /* Focus styles for accessibility */
        a:focus, button:focus, input:focus, select:focus, textarea:focus {
            outline: 3px solid rgba(255,255,255,0.08);
            outline-offset: 2px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            h1 {
                font-size: 32px;
            }

            h2 {
                font-size: 24px;
            }

            .container {
                padding: 0 var(--spacing-md);
            }

            .nav {
                gap: var(--spacing-lg);
            }

            .step-progress {
                flex-wrap: wrap;
            }

            .result-number {
                font-size: 40px;
            }
        }

        /* Mobile devices */
        @media (max-width: 480px) {
            :root {
                --spacing-sm: 8px;
                --spacing-md: 12px;
                --spacing-lg: 16px;
                --spacing-xl: 24px;
            }

            html, body {
                font-size: 14px;
            }

            h1 {
                font-size: 24px;
                margin: var(--spacing-lg) 0;
            }

            h2 {
                font-size: 18px;
                margin: var(--spacing-md) 0;
            }

            h3 {
                font-size: 16px;
                margin: var(--spacing-md) 0;
            }

            p {
                line-height: 1.4;
                margin-bottom: var(--spacing-md);
            }

            .container {
                max-width: 100%;
                padding: 0 var(--spacing-md);
            }

            .header-content {
                flex-direction: column;
                align-items: center;
                gap: var(--spacing-md);
            }

            .logo {
                font-size: 20px;
            }

            .nav {
                flex-direction: column;
                gap: var(--spacing-sm);
                width: 100%;
                text-align: center;
            }

            .nav a {
                padding: var(--spacing-sm) 0;
                display: block;
                border-bottom: 1px solid var(--color-border);
            }

            .nav a:last-child {
                border-bottom: none;
            }

            form {
                max-width: 100%;
                padding: var(--spacing-md);
            }

            .form-group {
                margin-bottom: var(--spacing-md);
            }

            label {
                font-size: 13px;
                margin-bottom: var(--spacing-sm);
            }

            input,
            select,
            textarea {
                font-size: 16px; /* Prevents zoom on iOS */
                padding: var(--spacing-sm) var(--spacing-md);
                width: 100%;
            }

            button {
                font-size: 14px;
                padding: var(--spacing-md) var(--spacing-lg);
                width: 100%;
            }

            .button {
                width: 100%;
                display: block;
            }

            .step-progress {
                gap: var(--spacing-sm);
                margin-bottom: var(--spacing-lg);
            }

            .progress-step {
                font-size: 11px;
                padding: var(--spacing-sm);
                flex: 1;
            }

            .result-number {
                font-size: 28px;
                margin: var(--spacing-lg) 0;
            }

            .result-subtitle {
                font-size: 14px;
            }

            .modifier-item {
                padding: var(--spacing-md);
                margin-bottom: var(--spacing-sm);
            }

            .recommendation-item {
                padding: var(--spacing-md);
                margin-bottom: var(--spacing-sm);
                font-size: 13px;
            }

            .scenario-button {
                font-size: 12px;
                padding: var(--spacing-sm) var(--spacing-md);
                margin: var(--spacing-sm) 0;
            }

            table {
                font-size: 12px;
                margin: var(--spacing-md) 0;
            }

            th, td {
                padding: var(--spacing-sm);
            }

            .faq-item {
                margin-bottom: var(--spacing-md);
            }

            .footer-content {
                flex-direction: column;
                gap: var(--spacing-md);
                padding: var(--spacing-md) 0;
            }

            .footer-content p {
                font-size: 12px;
                text-align: center;
            }
        }

        /* Very small phones */
        @media (max-width: 360px) {
            h1 {
                font-size: 20px;
            }

            h2 {
                font-size: 16px;
            }

            .result-number {
                font-size: 24px;
            }

            button {
                padding: var(--spacing-md) var(--spacing-sm);
            }

            input,
            select {
                font-size: 16px;
                padding: var(--spacing-sm);
            }
        }
    </style>

    @yield('styles')
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-content">
                <div class="logo">⚰️ Memento Mori</div>
                <nav class="nav">
                    <a href="{{ route('welcome') }}">Главная</a>
                    <a href="{{ route('methodology') }}">Методология</a>
                    <a href="{{ route('faq') }}">FAQ</a>
                    <a href="{{ route('sources') }}">Источники</a>
                    @if(session('calculator_data'))
                        <a href="{{ route('calculator.reset') }}">Сброс</a>
                    @endif
                </nav>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <p>&copy; {{ date('Y') }} Memento Mori. Статистический калькулятор продолжительности жизни.</p>
                <p>Это не медицинское предсказание, а статистическая оценка на основе научных исследований.</p>
            </div>
        </div>
    </footer>

    <script src="/js/calculator.js"></script>
    <script src="/js/scenarios.js"></script>
    @yield('scripts')
</body>
</html>
