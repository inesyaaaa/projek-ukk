<!DOCTYPE html>
<html>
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
<head>
    <title>Data Alumni</title>
   <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
      <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

</head>
  <div class="d-flex flex-row min-vh-100 bg-light">

    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column p-3 bg-white shadow-sm">
      <div class="d-flex align-items-center mb-4">
        <div class="sidebar-logo me-2 bg-primary text-white fw-bold rounded-circle d-flex justify-content-center align-items-center" style="width:35px;height:35px;">H</div>
        <span class="fw-bold fs-5">SMA CAHAYA</span>
      </div>
      <ul class="nav flex-column mb-auto">
        <li><a href="{{ route('dashboard') }}" class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link "><i class="fa-solid fa-grip me-2"></i>Dashboard</a></li>
        <li><a href="{{ route('alumni') }}" class="nav-link active"><i class="fa-solid fa-user me-2"></i>Data Alumni</a></li>
        <li><a href="{{ route('angkatan') }}" class="nav-link"><i class="fa-solid fa-calendar-days me-2"></i>Data Angkatan</a></li>
        <li><a href="#" class="nav-link"><i class="fa-solid fa-briefcase me-2"></i>Status Alumni</a></li>
        <li><a href="#" class="nav-link"><i class="fa-solid fa-gear me-2"></i>User Mangement</a></li>
    
      </ul>
      <hr>
      <a href="#" class="nav-link text-muted"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a>
    </aside>

<div class="container">
    <h2 class="mb-4 text-center">📚 Data Alumni</h2>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Form Tambah Data -->
    <form action="{{ route('alumni') }}" method="POST" class="card p-3 mb-4 shadow-sm">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="pekerjaan" class="form-control" placeholder="Pekerjaan">
            </div>
            <div class="col-md-3">
                <input type="text" name="pendidikan_lanjut" class="form-control" placeholder="Pendidikan Lanjut">
            </div>
            <div class="col-md-3">
                <input type="text" name="prestasi" class="form-control" placeholder="Prestasi">
            </div>
            <div class="col-12 mt-3 text-end">
                <button type="submit" class="btn btn-primary px-4">Tambah Data</button>
            </div>
        </div>
    </form>

    <!-- Tabel Data -->
    <table class="table table-bordered table-striped align-middle text-center shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Pekerjaan</th>
                <th>Pendidikan Lanjut</th>
                <th>Prestasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($alumnis as $index => $alumni)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $alumni->nama }}</td>
                    <td>{{ $alumni->pekerjaan }}</td>
                    <td>{{ $alumni->pendidikan_lanjut }}</td>
                    <td>{{ $alumni->prestasi }}</td>
                    <td>
                        <!-- Edit Form -->
                    
                       <a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-sm btn-warning">Edit</a>


                        <!-- Delete Form -->
                        <form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    
</div>

</body>
</html>
