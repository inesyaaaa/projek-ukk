<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Angkatan</title>
<link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
<link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">


</head>
<style>

body { background-color: #f8f9fa; }
    .card { dborder-radius: 1rem; overflow: hidden; }
    .card-heaer { background-color:  #0a1c4a;; color: white; }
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
 <!-- ✅ SIDEBAR -->
    <aside class="sidebar p-3 bg-white shadow-sm d-flex flex-column">
        <div class="d-flex align-items-center mb-4">
            <div class="sidebar-logo me-2 bg-primary text-white fw-bold rounded-circle d-flex justify-content-center align-items-center"
                 style="width:35px;height:35px;">
                H
            </div>
            <span class="fw-bold fs-5">SMA CAHAYA</span>
        </div>

        <ul class="nav flex-column mb-auto">
            <li><a href="{{ route('dashboard') }}" class="nav-link"><i class="fa-solid fa-solid fa-grip me-2"></i>Dashboard</a></li>
        <li><a href="{{ route('alumni') }}" class="nav-link active"><i class="fa-solid fa-user me-2"></i>Data Alumni</a></li>
            <li><a href="{{ route('angkatan') }}" class="nav-link"><i class="fa-solid fa-calendar-days me-2"></i>Data Angkatan</a></li>
            <li><a href="#" class="nav-link"><i class="fa-solid fa-briefcase me-2"></i>Status Alumni</a></li>
            <li><a href="{{ route('users.index') }}" class="nav-link active"><i class="fa-solid fa-gear me-2"></i>User Management</a></li>
        </ul>

        <hr>
    </aside>
<div class="container mt-5">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white text-center">
                    <h4 class="mt-2">Tambah Data Angkatan</h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


                    <form action="{{ route('angkatan.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">NISN</label>
                            <input type="text" name="nisn" class="form-control" required>
                            @error('nisn')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>

                </div>

            </div>

            <div class="text-center mt-3">
                <a href="{{ route('angkatan') }}" class="btn btn-secondary">Kembali</a>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
