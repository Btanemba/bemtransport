@include('partials.app-install-head')

@push('after_styles')
    <link rel="stylesheet" href="{{ asset('css/required-fields.css') }}?v={{ filemtime(public_path('css/required-fields.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin-sidebar.css') }}?v={{ filemtime(public_path('css/admin-sidebar.css')) }}">
@endpush
