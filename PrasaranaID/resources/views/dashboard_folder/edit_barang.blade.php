@extends('layout.sidebar')
@section('editbarang')

<div class="form-container">
    <form action="{{route('barang.update', $barang->id)}}" class="category-container" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <h2>Edit Barang</h2>
    <div class="mb-3">
            <label for="Image" class="form-label">Post Image</label>
            <input class="form-control" type="file" id="image" name="image" value="{{$barang->image}}">
        </div>
    <input name="name" type="text" value="{{$barang->name}}">
    <select name="category_id">
        <option value="">Pilih Category</option>
        @foreach($categories as $category)
        <option value="{{$category->id}}">{{$category->name}}</option>
        @endforeach
    </select>
    <input name="stock" type="text" value="{{$barang->stock}}">
    <input name="kondisi" type="text" value="{{$barang->kondisi}}">
    <!-- mengarahkan ke id yang mau di edit -->
    <button type="submit">Submit</button>
</form>
</div>
@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection 