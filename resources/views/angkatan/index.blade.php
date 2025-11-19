<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Angkatan</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
   <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

</head>
<style>
body { background-color: #f8f9fa; }
    .card { border-radius: 1rem; overflow: hidden; }
    .card-header { background-color:  #0a1c4a;; color: white; }
    .pagination { justify-content: center; }
 /* Sidebar */
.sidebar {
  width: 230px;
  border-right: 1px solid #eee;
}
.sidebar .nav-link {
  color: #555;
  border-radius: 8px;
  margin-bottom: 6px;
  padding: 8px 12px;
}
.sidebar .nav-link.active,
.sidebar .nav-link:hover {
  background-color: #eef3ff;
  color: #0d6efd;
  font-weight: 500;
}
    </style>
<body class="bg-light">
      <div class="d-flex flex-row min-vh-100 bg-light">
 <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column p-3 bg-white shadow-sm">
      <div class="d-flex align-items-center mb-4">
        <div class="sidebar-logo me-2 bg-primary text-white fw-bold rounded-circle d-flex justify-content-center align-items-center" style="width:35px;height:35px;">H</div>
        <span class="fw-bold fs-5">SMA CAHAYA</span>
      </div>
      <ul class="nav flex-column mb-auto">
        <li><a href="{{ route('dashboard') }}" class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link "><i class="fa-solid fa-grip me-2"></i>Dashboard</a></li>
        <li><a href="{{ route('alumni') }}" class="nav-link "><i class="fa-solid fa-user me-2"></i>Data Alumni</a></li>
        <li><a href="{{ route('angkatan') }}" class="nav-link active"><i class="fa-solid fa-calendar-days me-2"></i>Data Angkatan</a></li>
        <li><a href="{{ route('users.index') }}" class="nav-link"><i class="fa-solid fa-gear me-2"></i>User Mangement</a></li>
    
      </ul>
      <hr>
      <a href="#" class="nav-link text-muted"><i class="bi bi-box-arrow-left me-2"></i>Logout</a>
    </aside>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Angkatan</h2>
        <a href="{{ route('angkatan.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Angkatan
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

<table class="table table-bordered table-striped shadow-sm">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Jenis Kelamin</th>
            <th width="180px">Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($angkatans as $index => $angkatan)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $angkatan->nama }}</td>
            <td>{{ $angkatan->nisn }}</td>
            <td>{{ $angkatan->jenis_kelamin }}</td>

            <td>
                <a href="{{ route('angkatan.edit', $angkatan->id) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>

                <form action="{{ route('angkatan.destroy', $angkatan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center text-muted">Belum ada data angkatan.</td>
        </tr>
        @endforelse
    </tbody>
</table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
