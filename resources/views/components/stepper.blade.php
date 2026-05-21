@props([
    'steps'   => [],  //  {{-- [['label'=>'Resume'],['label'=>'Email'],['label'=>'Salary']] --}}
    'current' => 1,   //  {{-- 1-based active step index --}}
])

{{--
    Usage:
    <x-stepper :steps="[
        ['label' => 'Resume'],
        ['label' => 'Email'],
        ['label' => 'Salary'],
    ]" :current="2"/>
--}}

<div class="display-grid">
    <div class="stepper">
        @foreach($steps as $index => $step)
            @php $stepNumber = $index + 1; @endphp

            <div class="stepper-item">
                <div class="stepper-key {{ $stepNumber <= $current ? 'active' : '' }}">
                    {{ $stepNumber }}
                </div>
                <div class="stepper-value">{{ $step['label'] }}</div>
            </div>

            @if(!$loop->last)
                <div class="stepper-divider"></div>
            @endif
        @endforeach
    </div>
</div>
