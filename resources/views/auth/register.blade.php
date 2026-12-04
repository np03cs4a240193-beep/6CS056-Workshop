<h1>Register</h1>

@foreach ($errors->all() as $error)
    <p style="color:red">{{ $error }}</p>
@endforeach

<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
    <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
    <input type="password" name="password" placeholder="Password">
    <input type="password" name="password_confirmation" placeholder="Confirm password">
    <button type="submit">Register</button>
</form>

<a href="/login">Login</a>