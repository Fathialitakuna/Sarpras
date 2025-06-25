@extends('layout.sidebar')
@section('peminjaman')
<div class="form-container">
    <form action="{{route('peminjaman.store')}}" class="upload-container" method="POST" enctype="multipart/form-data">
    @csrf
    <h2>Peminjaman</h2>

    <input name="borrower_name" type="text" placeholder="Nama Peminjam" required> 
    <select name="barang_id" required>
            <option value="">Pilih Barang</option>
            @foreach($barangs as $b)
                <option value="{{ $b->id }}">{{ $b->name }}</option>
            @endforeach
    </select>   
    <input type="number" name="jumlah" placeholder="Jumlah" min="1" required>
    <input name="lokasi" type="text" placeholder="Lokasi" required> 

    <label>Tanggal Pinjam</label>
        <input type="date" name="borrow_date" required>

    <label>Tanggal Kembali</label>

        <input type="date" name="return_date" required>
    <button type="submit">Submit</button>
</form>
</div>

@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection 