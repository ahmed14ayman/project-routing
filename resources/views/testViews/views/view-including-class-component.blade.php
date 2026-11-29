{{-- for live reloading: --}}
@vite('resources/js/app.js')

@php
    $message = 'message from view file';
@endphp

<x-testcomponents.class-component class="mb-4" type="error" :message="$message" ::class="{danger: isDeleting}" />