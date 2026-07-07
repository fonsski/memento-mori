@props(['steps' => [], 'current' => 1])

<div class="step-progress" role="progressbar" aria-valuemin="1" aria-valuemax="{{ count($steps) }}" aria-valuenow="{{ $current }}">
    @foreach($steps as $index => $title)
        @php
            $stepIndex = $index + 1;
            $classes = 'step';
            if ($stepIndex == $current) $classes .= ' active';
            if ($stepIndex < $current) $classes .= ' completed';
        @endphp
        <div class="{{ $classes }}">
            <div class="step-number">{{ $stepIndex }}</div>
            <div class="step-title">{{ $title }}</div>
        </div>
    @endforeach
</div>
