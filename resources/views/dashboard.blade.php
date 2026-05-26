<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Aplikasi Kas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DATA TABLES -->
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand d-flex align-items-center">
            <img src="{{ asset('img/logo-uang.jpg') }}" width="40" class="me-2">
            Aplikasi Uang Kas
        </span>
    </div>
</nav>

<!-- MAIN -->
<div class="d-flex">

    <!-- SIDEBAR -->
    <div class="d-flex flex-column flex-shrink-0 p-3 bg-dark text-white vh-100" style="width: 230px;">

        <ul class="nav flex-column">

          <li class="nav-item">
              <a href="/dashboard" class="nav-link text-white fs-6 py-2 px-3">
                  Dashboard
              </a>
          </li>

          <li class="nav-item">
              <a href="/lihat_kelas" class="nav-link text-white fs-6 py-2 px-3">
                  Data Kelas
              </a>
          </li>

          <li class="nav-item">
              <a href="/siswa" class="nav-link text-white fs-6 py-2 px-3">
                  Data Siswa
              </a>
          </li>
          <li class="nav-item">
              <form action="/logout" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-link text-white p-0">
                    Logout
                </button>
            </form>
          </li>

      </ul>
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1 p-4 bg-light">

        <div class="card shadow-sm border-0">
            <div class="card-body">

                <h2 class="mb-3">@yield('judul-content')</h2>
                <hr>

                @yield('content')

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        $('#tableSiswa').DataTable();
    });
</script>
</body>
</html>