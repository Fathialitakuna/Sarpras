<!-- memberitau agar bisa konek ke layout/sidebar -->
@extends('layout.sidebar')

<!-- mengisi konten/isinya, penamaannya bebas tidak harus 'content' -->
@section('tablebarang')
<a href="{{route('barang.create')}}">Add Barang</a>

<div class="table-container">
    <table id="myTable" class="table-display">
        <thead>
            <tr>
                <th>Image</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Stock Barang</th>
                <th>Kondisi</th>
                <th>Action</th>
                
            </tr>
        </thead>
        <tbody>
            @foreach ($barang as $b)
            <tr>
                <td><img style="width: 50px; height: 50px;" src="{{ asset($b->image) }}" alt="{{ $b->name }}"></td>
                <td>{{ $b->name }}</td>
                <td>{{ $b->category->name}}</td>
                <td>{{ $b->stock }}
                    <form action="{{ route('barang.tambahstok', $b->id) }}" method="POST">
                        @csrf
                        <input type="number" name="tambah_stock" placeholder="Tambah Stock" class="input-number" required>
                        <button type="submit" class="submit-btn">Submit</button>
                    </form>
                </td>    
                <td>{{ $b->kondisi }}</td>
                
         
                <td>
                    <button type="submit"><a href="{{route('barang.edit', $b->id)}}">edit</a></button>

                    <form action="{{route('barang.delete', $b->id)}}" method="post"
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
<!-- end/akhir dari  konten -->

@section('css.table')
<link rel="stylesheet" href="{{ asset('style/table.css') }}">
@endsection

@section('javascript')
<script>
    let table = new DataTable('#myTable', {
        responsive: true
    });
</script>
@endSection


<!-- </html> -->