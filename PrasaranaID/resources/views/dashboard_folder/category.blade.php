@extends('layout.sidebar')
@section('upcategory')
<div class="form-container">
    <form action="{{ '/category' }}" class="category-container" method="post">
        @csrf
        <h2>category</h2>
        <input name="name" type="text" placeholder="Name">
        <button type="submit">Submit</button>
    </form>
</div>

@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection