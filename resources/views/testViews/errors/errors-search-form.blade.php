@if (session('error'))
<div >{{ session('error') }}</div>

@endif


<form  action="{{ url('errors-laravel-built-in-exception-send-form') }}" method="post">
@csrf

    <div>
        <input name="user_id" type="text" value="{{ old('user_id') }}" placeholder="User id">
    </div>

    <input type="submit" value="Search">


</form>