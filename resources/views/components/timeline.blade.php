@props([
    'items'   => [],  //  {{-- [['title'=>'...','desc'=>'...','time'=>'...','done'=>true]] --}}
])

{{--
    Usage:
    <x-timeline :items="[
        ['title' => 'Project Started',  'desc' => 'Kicked off',    'time' => '2 hours ago', 'done' => true],
        ['title' => 'Components Added', 'desc' => 'All done',      'time' => '1 hour ago',  'done' => true],
        ['title' => 'Deploy to Prod',   'desc' => 'Ready to ship', 'time' => 'Upcoming',    'done' => false],
    ]"/>
--}}

<div class="timeline">
    @foreach($items as $index => $item)
        @php $step = $index + 1; @endphp

        <div>
            <span class="timeline-key {{ !empty($item['done']) ? 'active' : '' }}">
                {{ $step }}
            </span>
            @if(!$loop->last)
                <div class="timeline-divider {{ !empty($item['done']) ? 'active' : '' }}"></div>
            @endif
        </div>

        <div class="timeline-content max-width-400">
            <div class="timeline-content-title">{{ $item['title'] }}</div>
            <div class="timeline-content-desc">{{ $item['desc'] ?? '' }}</div>
            <div class="timeline-content-time">{{ $item['time'] ?? '' }}</div>
        </div>
    @endforeach
</div>
