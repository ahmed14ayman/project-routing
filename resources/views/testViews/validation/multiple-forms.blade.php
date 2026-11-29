
<form name="formNameFirst" action="{{ url('/validation-multiple-forms') }}" method="POST">
@csrf
    <div>
        email {{ $errors->formNameFirst->first('email') }}
        <input name="email" type="text" value="{{ old('email') }}" >
    </div>


    Send form 
    <input name="formNameFirst" type="submit" value="Send">

</form>

<form name="formNameSecond" action="{{ url('/validation-multiple-forms') }}" method="post">
@csrf
    <div>
        title {{ $errors->formNameSecond->first('title') }}
        <input name="title" type="text" value="{{ old('title') }}">
    </div>

    Send form
    <input name="formNameSecond" type="submit" value="send">

</form>