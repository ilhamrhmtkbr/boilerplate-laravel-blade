@if (session('success'))
    <x-toast id="toast-success" variant="success" :message="session('success')" :auto="true"/>
@endif
@if ($errors->any())
    <x-toast id="toast-error" variant="danger" :message="$errors->first()" :auto="true"/>
@endif
