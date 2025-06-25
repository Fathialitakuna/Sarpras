@extends('layout.sidebar')
@section('editcategory')
    <form action="{{route('category.update', $categories->id)}}" class="category-container" method="post">
        @csrf
        @method('PUT')
        <h2>category</h2>
        <input name="name" type="text" value="{{$categories->name}}"> 
        <!-- mengarahkan ke id yang mau di edit -->
        <button type="submit" class="btn btn-warning">Submit</button>
    </form>
    @endSection
    
    

   