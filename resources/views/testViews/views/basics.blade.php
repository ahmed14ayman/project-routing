{{-- for live reloading: --}}
@vite('resources/js/app.js')

<h3>variable, function</h3>
<p>Variable from controller: {{ $name }}</p>
<p>id from controller: {{ $id}}</p>
{{-- {{!! $script !!}} not escaped, xss vulnerable  --}}
<p>@{{ name }} for vue javascript variables</p>
@verbatim
    <p>{{ name }}, for vue javascript variables using @verbatim
        directive, prevents: @{{ name }}</p>
@endverbatim

<script>
    var app = {{ 
        Js::from(['name'=> 'John','age'=> 30])
     }} // array comes form backend
     console.log(app.name,app.age);
</script>

<p>php time function: {{ time() }}</p>

<?php
echo 1+1
?>
<!-- *****************************************
    comments 
************************************************ -->
{{-- This comment will not be present in the rendered HTML --}}

<!-- This comment is present in the rendered HTML -->

<!-- *****************************************
    directives
************************************************ -->
<h3>directives</h3>
@auth
<p>The user is authenticated</p>

@endauth

@guest
    <p> The user is not authenticated</p>
@endguest

@env('staging','production','local')
<p>The application is running in "staging" or  "production" or "local"</p> 
@endenv

<!-- *****************************************
    php variable, if, loops
************************************************ -->
<h3>php variables, if, loops</h3>

@php
$users = ['John','Adam','Paul'];
@endphp

@foreach($users as $user)
    <!-- exclude Adam -->
    {{-- @continue($user == 'Adam') --}}
    {{-- @break($user == 'Adam') --}}
<p>{{ $user }}</p>

@endforeach

@for($i = 0; $i < 10; $i++)
    The current value is {{ $i }} <br>
@endfor


@if(count($users) === 1)
    <p>one user</p>
@elseif(count($users)> 1)
<p>multiple users!</p>
@else 
<p>No users</p>
@endif
<br>


@isset($users)
<p>$users is defined and is not null</p>
@endisset
<br>


@empty($users)
<p>$users is "empty"</p>
@endempty










