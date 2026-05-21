@props([
    'headers' => [],   // {{-- ['No', 'Title', 'Actions'] --}}
])

{{--
    Usage:
    <x-table :headers="['No', 'Name', 'Email', 'Actions']">
        <tr>
            <td>1.</td>
            <td class="fit">John Doe</td>
            <td>john@example.com</td>
            <td class="action">
                <a href="/users/1" class="text-primary">View</a>
                <a href="/users/1/edit" class="text-success">Edit</a>
                <form method="POST" action="/users/1">
                    @csrf @method('DELETE')
                    <button class="button-clear-style text-warning">Delete</button>
                </form>
            </td>
        </tr>
    </x-table>
--}}

<div class="display-grid">
    <div class="table-content">
        <table>
            <thead>
                <tr>
                    @foreach($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                {{ $slot }}
            </tbody>
        </table>
    </div>
</div>
