{{-- __INHERITANCE_LAYOUTS__ --}}
{{-- for live reloading: --}}
@vite('resources/js/app.js')

@extends('testviews.views.layout')
@section('title', 'Page Title',)
  
@section('sidebar')
    <p>form parent sidebar: @parent</p>
    <p>this is the sidebar from child view.</p>
    
@endsection

@section('content')
    <p>this is the main content of the child view </p>
@endsection

{{-- if view has separate javascript --}}
@push('scripts')
    <script src="/example.js"></script>

@endpush

{{-- prevent duplicate if foreach loop, also css styles --}}
@for($a=1; $a<=10; $a++)
    @pushOnce('scripts')
    <script>
        //Your custom JavaScript code here
    </script>
    @endPushOnce
@endfor