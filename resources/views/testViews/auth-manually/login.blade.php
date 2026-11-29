<h1>loginnnnnn</h1>

@foreach ($errors->all() as $error )
<b> {{ $error }} </b><br>
  
@endforeach

<form action="{{ route('login-user-manually-post') }}" method="POST">
  @csrf
  Email
  <input type="email" name="email">
  Password
  <input type="password" name="password" id="password">
  

  <button type="submit">login</button>
  <a href="forget-password"> forget-password</a>

</form>
