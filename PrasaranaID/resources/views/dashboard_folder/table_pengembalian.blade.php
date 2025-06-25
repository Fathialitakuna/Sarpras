@extends('layout.sidebar')

@section('tablepengembalian')

<div style="display: flex; padding: .5rem 4rem; gap: 1rem;">
    <a href="{{ route('pengembalian.create') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;" class="block text-gray-700 hover:text-blue-600">Ajukan Pengembalian</a>
    <a href="{{ route('pengembalian.export') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;" class="block text-gray-700 hover:text-blue-600">Export EXCEL</a>
</div>

<div class="table-container">
    <div class="table-scroll">
    <table id="myTable" class="table-display" >
        <thead>
            <tr>
                <th>Code Pengembalian</th>
                <th>Code Peminjaman</th>
                <th>Nama Peminjam</th>
                <th>Nama Barang</th>
                <th>Jumlah Barang</th>
                <th>Lokasi</th>
                <th>Tgl Peminjaman</th>
                <th>Tgl Pengembalian</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengembalians as $pengembalian) 
            <tr>
                <td>{{ $pengembalian->code }}</td>
                <td>{{ $pengembalian->peminjaman->code }}</td>
                <td>{{ $pengembalian->peminjaman->borrower_name }}</td>
                <td>{{ $pengembalian->peminjaman->barangs->name }}</td>
                <td>{{ $pengembalian->peminjaman->jumlah }}</td>
                <td>{{ $pengembalian->peminjaman->lokasi }}</td>
                <td>{{ $pengembalian->peminjaman->borrow_date }}</td>
                <td>{{ $pengembalian->tanggal_pengembalian }}</td>
                <td>{{ $pengembalian->kondisi }}</td>
                
                 <!-- menambahkan status -->
                <td>{{ ucfirst($pengembalian->status) }}</td>
                <td>
                    @if ($pengembalian->status == 'pending')
                    <form action="{{ route('pengembalian.approve', $pengembalian->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form action="{{ route('pengembalian.reject', $pengembalian->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="99" style="text-align: center;">Tidak ada data pengembalian</td>
            </tr>
            @endforelse
        </tbody>

    </table>
    </div>
</div>
@endSection
<!-- end/akhir dari  konten -->

@section('css.table')
<link rel="stylesheet" href="{{ asset('style/table.css') }}">
@endsection