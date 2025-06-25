@extends('layout.sidebar')
@section('upbarang')
<div class="form-container">
    <form action="{{route('barang.add')}}" class="upload-container" method="post" enctype="multipart/form-data">
    @csrf
    <h2>Upload</h2>
    <div class="mb-3">
            <label for="Image" class="form-label">Post Image</label>
            <input class="form-control" type="file" id="image" name="image">
        </div>
    <input name="name" type="text" placeholder="Name">
    <select name="category_id">
        <option value="">Pilih Category</option>
        @foreach($categories as $category)
        <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach
    </select>
    <input type="text" name="stock" placeholder="Stock">
    <input name="kondisi" type="text" placeholder="Kondisi">
    <button type="submit">Submit</button>
</form>
</div>

@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection 