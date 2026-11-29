{{-- for live roloading --}}
@vite('resources/js/app.js')

@php
    $isActive = true;
    $hasError = false;
    $version = '1.2.3';
@endphp

<span @class([
    'p-4',
    'text-gray-500'=>! $isActive,
    'bg-red'=>$hasError
])></span>

<span @style([
    'background-color: red',
    'font-weight: bold'=> $isActive,
])></span> 

<input type="checkbox" name="active" value="active" @checked(old('active',$isActive)) />

<select name="" id="">
    <option value="option">option</option>
    <option value="{{ $version }}"
   @selected(old('version'==$version))>$version</option>
</select>

<button type="submit" @disabled(true)>submit</button>

<form action="/example" method="POST">
    {{-- patch,delete --}}
    @method('PUT')
    @csrf
</form>

{{-- All variables that are available to the parent view will be made available to the included view --}}
@include('testViews.views.included',['status'=>'complete'])




