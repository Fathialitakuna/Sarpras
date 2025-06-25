@extends('layout.sidebar') 
@section('register')
    <link rel="stylesheet" href="{{ asset('style/register.css') }}">

    <form action="{{ '/register' }}" class="register-container" method="post">
        @csrf
        <h2>Register</h2>
        <input name="name" type="text" placeholder="Name">
        <input name="email" type="text" placeholder="Email">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Register</button>
    </form>
     @endSection

     @section('css.register')
<link rel="stylesheet" href="{{ asset('style/register.css') }}">
@endsection
