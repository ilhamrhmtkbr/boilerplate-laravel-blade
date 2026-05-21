@props([
    'items' => [],   // {{-- e.g. [['label'=>'Home','url'=>'/'],['label'=>'About','url'=>null]] --}}
])

{{--
    Usage:
    <x-breadcrumb :items="[
        ['label' => 'Home',     'url' => '/'],
        ['label' => 'Products', 'url' => '/products'],
        ['label' => 'Detail',   'url' => null],
    ]"/>
--}}

<div class="breadcrumb">
    @foreach($items as $index => $item)
        @if($index > 0)
            <span>></span>
        @endif

        @if(!empty($item['url']))
            <a href="{{ $item['url'] }}" class="breadcrumb-item">{{ $item['label'] }}</a>
        @else
            <a class="breadcrumb-item active">{{ $item['label'] }}</a>
        @endif
    @endforeach
</div>
