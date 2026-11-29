<h1>Registerrrrrr</h1>

@foreach ($errors->all() as $error )
<b> {{ $error }} </b><br>
  
@endforeach

<form action="{{ route('register-user-manually-post') }}" method="POST">
  @csrf
  name
  <input type="text" name="name">
  Email
  <input type="email" name="email">
  Password
  <input type="password" name="password" id="password">
  Confirm password
  <input type="password" name="password_confirmation">

  <button type="submit">Register</button>


</form>
