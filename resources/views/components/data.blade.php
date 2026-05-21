@props([
    'key'   => '',
    'value' => '',
    'rows'  => [],   // {{-- [['key'=>'Name','value'=>'Ilham'],[...]] --}}
])

{{--
    Usage — single row:
    <x-data key="Name" value="Ilham Rahmat Akbar"/>

    Usage — multiple rows:
    <x-data :rows="[
        ['key' => 'Name',     'value' => 'Ilham Rahmat Akbar'],
        ['key' => 'Position', 'value' => 'Fullstack Dev'],
    ]"/>
--}}

@if(count($rows))
    @foreach($rows as $row)
        <div class="data">
            <div class="data-key">{{ $row['key'] }}</div>
            <div class="data-value">{{ $row['value'] }}</div>
        </div>
    @endforeach
@else
    <div class="data">
        <div class="data-key">{{ $key }}</div>
        <div class="data-value">{{ $value ?: $slot }}</div>
    </div>
@endif
