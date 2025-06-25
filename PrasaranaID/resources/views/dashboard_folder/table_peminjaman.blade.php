@extends('layout.sidebar')
@section('tablepeminjaman')

<div style="display: flex; padding: .5rem 4rem; gap: 1rem;">
    <a href="{{ route('peminjaman') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;" class="block text-gray-700 hover:text-blue-600">Ajukan Peminjaman</a>
    <a href="{{ route('peminjaman.export') }}" style="display: block; width: fit-content; padding: .5rem 1rem; border-radius: 1rem; background: #6ea0ad; color: white; text-decoration: none;" class="block text-gray-700 hover:text-blue-600">Export EXCEL</a>
</div>

<div class="table-container">
    <table id="myTable" class="table-display">
        <thead>
            <tr>
                <th>Code</th>
                <th>Nama Peminjam</th>
                <th>Nama Barang</th>
                <th>Jumlah Barang</th>
                <th>Lokasi</th>
                <th>Tgl Peminjaman</th>
                <th>Tgl Pengembalian</th>
                <th>Status</th>
                <th>approval</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($barangs as $b)
            <!-- harus sesuai dengan variable yang di PageController -->
            <tr>
                <td>{{ $b->code }}</td>
                <td>{{ $b->borrower_name}}</td>
                <td>{{ $b->barangs->name ?? '-'}}</td>
                <td>{{ $b->jumlah}}</td>
                <td>{{ $b->lokasi}}</td>
                <td>{{ $b->borrow_date}}</td>
                <td>{{ $b->return_date}}</td>
                <!-- menambahkan status -->
                <td>{{ ucfirst($b->status) }}</td>
                <td>
                    @if ($b->status == 'pending')
                    <form action="{{ route('peminjaman.approve', $b->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form action="{{ route('peminjaman.reject', $b->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                    </form>
                    @endif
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