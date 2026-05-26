@extends('dashboard')
@section('content')
  
    @section('judul-content','Input Data Kelas')
<div>
    <form action="simpan_kelas" method="POST">
        @csrf
        <label>Nama Kelas :</label>
        <input class="form-control" type="text" name="nama_kelas" placeholder="Masukkan Nama" aria-label="default input example">

        <label>Tahun Ajar :</label>
        <input class="form-control" type="text" name="tahun_ajar" placeholder="Contoh : 2025/2026" aria-label="default input example">

        <label>Saldo Kelas :</label>
        <input class="form-control" type="number" name="saldo_kelas" aria-label="default input example">

        <button class="btn btn-primary mt-3" type="submit">SIMPAN</button>
        <button class="btn btn-danger mt-3" type="reset">HAPUS</button>
    </form>
    </div>

@endsection