@extends('layout.sidebar') 
@section('tableuser')
<a  href="{{ route('register') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;">🙍‍♂️➕ Tambah User</a>
<div class="table-container">
    <div class="table-scroll">
    <table id="myTable" class="table-display">
        <thead>
            <tr>
                <th>Id</th>
                <th>Nama User</th>
                <th>Email</th> 
                <th>Action</th>  
            </tr>
        </thead>
        <tbody>
            @foreach ($user as $s)
            <tr>
                <td>{{ $s->id }}</td>
                <td>{{ $s->name }}</td>
                <td>{{ $s->email }}</td>
                
                <td>
                    <button>
                         <a href="{{route('user.edit', $s->id)}}">edit</a>
                    </button>
                   

                    <form action="{{route('user.delete', $s->id)}}" method="post"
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
</div>
    @endSection

     @section('css.table')
<link rel="stylesheet" href="{{ asset('style/table.css') }}">
@endsection
