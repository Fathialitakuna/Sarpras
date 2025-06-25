@extends('layout.sidebar')
@section('edituser')

<div class="form-container">
    <form action="{{route('user.update', $user->id)}}" class="category-container" method="post">
    @csrf
    @method('PUT')
    <h2>Edit User</h2>
    <input name="name" type="text" value="{{$user->name}}">
    <input name="email" type="text" value="{{$user->email}}">
    <!-- mengarahkan ke id yang mau di edit -->
    <button type="submit">Submit</button>
</form>
</div>
@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection 