I'm an anonymous component
{{-- default type is info, we can override this when calling component --}}
@props(['property1'=>'property1Value','type'=>'info','message'])

{{-- this reprseents fixed attributes defined when calling component in view file (not listed in props) --}}
<p>attributes: {{ $attributes }}</p>
{{ $property1 }} {{ $message }}

<p>attributes merge: {{ $attributes->merge(['class'=>'alert alert-'.$type]) }}</p>

<p {{ $attributes->merge(['class'=> 'alert alert-'.$type]) }}>{{ $message }}

</p>