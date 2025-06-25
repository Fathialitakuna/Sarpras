@extends('layout.sidebar')
@section('tablecategory')
<a  href="{{ route('category') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;" class="block text-gray-700 hover:text-blue-600">📁➕ tambah category</a>
<div class="table-container">
    <table id="myTable" class="table-display">
        <thead>
            <tr>
                <th>Id</th>
                <th>Category Name</th>
                <th>Action</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                
                <td>
                    <button type="submit"><a href="{{route('category.edit', $category->id)}}">edit</a></button>

                    <form action="{{route('category.delete', $category->id)}}" method="post"
                        onsubmit="return confirm('Apakah akan dihapus');"> 
                        <!-- logic untuk delete dari id yg dipilih dan alert untuk peringatan delete -->
                        @csrf
                        @method('DELETE')
                        <!-- memanggil method delete -->
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endSection

@section('css.table')
<link rel="stylesheet" href="{{ asset('style/table.css') }}">
@endsection
    
