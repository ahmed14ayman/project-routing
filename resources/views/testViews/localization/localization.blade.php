
{{ __('messages.welcome',['name' => 'Robert']) }}
<br>

{{ trans_choice('messages.apples',1) }}
<br>

<!-- json -->
{{ __('Welcome :name',['name'=>"Robert"]) }}
<br>
{{ trans_choice('There is one apple|There are many apples',2) }}