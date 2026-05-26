@extends('dashboard')
@section('content')
  
    @section('judul-content','Data Kelas')
    <a class="btn btn-primary mb-3" href="/input_kelas" role="button">Data Baru</a>
    
    <div class="table-responsive">
      <!-- DATA TABLES -->
      <table id="tableSiswa" class="table table-bordered table-striped">
        <thead>
          <tr>
            <th scope="col">No</th>
            <th scope="col">Nama Kelas</th>
            <th scope="col">Tahun Ajar</th>
            <th scope="col">Saldo Kelas</th>
            <th>Ubah</th>
            <th>Hapus</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($kelas as $data)       
          <tr>
            <th scope="row">{{ $loop->iteration }}</th>
            <td>{{ $data->nama_kelas }}</td>
            <td>{{ $data->tahun_ajar }}</td>
            <td>{{ $data->saldo_kelas }}</td>
            <td>
              <a class="btn btn-warning" href="/ubah_kelas/{{ $data->id_kelas }}" role="button">Ubah</a>
            </td>
            <td>
              <form action="/hapus_kelas/{{ $data->id_kelas }}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" type="submit">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
@endsection