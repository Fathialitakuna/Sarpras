@extends('layout.sidebar')
@section('pengembalian')

<div class="form-container">
<form action="{{ route('pengembalian.store') }}" method="POST">
    @csrf

    <h1>Form Pengembalian</h1>
    <label for="peminjaman_id">Pilih Peminjaman:</label>
    <select name="peminjaman_id" id="peminjaman_id">
        @foreach($peminjamans as $peminjaman)
            <option value="{{ $peminjaman->id }}">
                {{ $peminjaman->code }} &nbsp; {{ $peminjaman->borrower_name }}
            </option>
        @endforeach
    </select>

    <br><br>
    <label for="tanggal_pengembalian">Tanggal Pengembalian:</label>
    <input type="date" name="tanggal_pengembalian" required>

    <br><br>
    <label for="kondisi">Kondisi:</label>
    <textarea name="kondisi"></textarea>

    <br><br>
    <button type="submit">Submit</button>
</form>
</div>

@endSection

@section('css.form')
<link rel="stylesheet" href="{{ asset('style/form.css') }}">
@endsection 