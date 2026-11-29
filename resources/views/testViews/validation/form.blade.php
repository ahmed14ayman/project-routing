{{-- for live reloading --}}
@vite('resources/js/app.js')

@foreach($errors->all() as $error)
    <b>{{ $error }}</b> <br>
@endforeach
@if($errors->any())
    also possible
@endif

{{-- <form action="{{ url('validation') }}" method="POST" enctype="multipart/form-data"> --}}
<form action="{{ url('validation-custom-class/optionalParameterValue') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div>
        email
        <input name="email" type="text" value="{{ old('email') }}">
        @error('email') <b>{{ $message }} </b> @enderror
    </div>

    <div>
        title
        <input name="title" type="text" value="{{ old('title') }}">
        @error('title') <b>{{ $message }} </b> @enderror
    </div>
    
    <div>
        photo
        <input name="photo" type="file" ">
        @error('photo') <b>{{ $message }} </b> @enderror
    </div>

    <div>
        name
        <input name="name" type="text" value="{{ old('name') }}">
        @error('name') <b>{{ $message }} </b> @enderror
    </div>

    <div>
        credit_card_number
        <input name="credit_card_number" type="text" value="{{ old('credit_card_number') }}">
        @error('credit_card_number') <b>{{ $message }} </b> @enderror
    </div>
    <div>
        payment_type
        <input name="payment_type" type="text" value="cc">
        @error('payment_type') <b>{{ $message }} </b> @enderror
    </div>
    <div>
        publish_at
        <input name="publish_at" type="text" value="{{ old('publish_at') }}">
        @error('publish_at') <b>{{ $message }} </b> @enderror
    </div>  

    <div>
        start_date
        <input name="start_date" type="date" value="{{ old('start_date') }}">
        @error('start_date') <b>{{ $message }} </b> @enderror
    </div>

    <div>
        password
        <input name="password" type="password" value="{{ old('password') }}">
        @error('password') <b>{{ $message }} </b> @enderror
    </div>

    <div>
        v1.0
        <input name="v1.0" type="text" value="{{ old('v1.0') }}">
        @error('v1.0') <b>{{ $message }} </b> @enderror
    </div>







        
        Send form 
        <input type="submit" value="Send">
    
</form>
