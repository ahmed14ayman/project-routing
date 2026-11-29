{{-- __ANONYMOUS_COMPONENTS__ --}}
{{-- for live reloading: --}}
@vite('resources/js/app.js') 

@php
    $message = 'message from view file';
@endphp
<x-testcomponents.anonymous-component class="mb-4" type="error" :message="$message"/>
{{-- :message for dynamic variables, other attributes are without collon : (fixed strings) --}}