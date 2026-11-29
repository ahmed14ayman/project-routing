I'm a class component!

@props(['type'=>'info', 'message'])

<p>merged attributes: {{ $attributes->merge(['class'=>'alert alert-' . $type]) }}</p>

<div {{ $attributes->merge(['class'=> 'alert alert'.$type]) }}>
    {{ $message }} , {{ $fromclasscomponent }}
</div>
<!-- $fromclasscomponent is not defined in props -->


{{-- dynamic component, testcomponents anonymouscomponent can be dynamic name at runtime --}}
<x-dynamic-component component="testcomponents.anonymous-component" message="dynamic component called"/>