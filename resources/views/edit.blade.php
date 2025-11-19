<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Alumni - SMA Cahaya</title>

   <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
   <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">


    <style>
        body {
            background-color: #f8f9fa;
        }

        /* Layout utama */
        .main-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 230px;
            background-color: #fff;
            border-right: 1px solid #eee;
            padding: 1.2rem;
        }

        .sidebar .sidebar-logo {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
            background-color: #0a1c4a;
        }

        .sidebar .nav-link {
            color: #555;
            border-radius: 8px;
            margin-bottom: 6px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background-color: #eef3ff;
            color: #0d6efd;
            font-weight: 500;
        }

        .sidebar hr {
            margin: 1.2rem 0;
        }

        /* Konten utama */
        .content {
            flex-grow: 1;
            padding: 2rem;
        }

        .card-header {
            background-color: #0a1c4a;
            color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #eee;
            }
        }
    </style>
</head>
<body>

<div class="main-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar shadow-sm">
        <div class="d-flex align-items-center mb-4">
            <div class="sidebar-logo text-white fw-bold rounded-circle d-flex justify-content-center align-items-center me-2">
                H
            </div>
            <span class="fw-bold fs-5 text-dark">SMA CAHAYA</span>
        </div>

        <ul class="nav flex-column mb-auto">
            <li><a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid"></i> Dashboard</a></li>
            <li><a href="{{ route('alumni') }}" class="nav-link active"><i class="bi bi-person-lines-fill"></i> Data Alumni</a></li>
            <li><a href="{{ route('angkatan') }}" class="nav-link"><i class="fa-solid fa-calendar-days"></i> Data Angkatan</a></li>
            <li><a href="#" class="nav-link"><i class="fa-solid fa-briefcase"></i> Status Alumni</a></li>
            <li><a href="#" class="nav-link"><i class="fa-solid fa-gear"></i> User Management</a></li>
        
        
        
        </ul>
        

        <hr>

        <a href="#" class="nav-link text-muted"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="content">
        <div class="container">
            <div class="card shadow-sm">
                <div class="card-header">
                    <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Data Alumni</h4>
                </div>
                <div class="card-body">
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('alumni.update', $alumni->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama</label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                   value="{{ old('nama', $alumni->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="pekerjaan" class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" id="pekerjaan" class="form-control"
                                   value="{{ old('pekerjaan', $alumni->pekerjaan) }}">
                        </div>

                        <div class="mb-3">
                            <label for="pendidikan_lanjut" class="form-label fw-semibold">Pendidikan Lanjut</label>
                            <input type="text" name="pendidikan_lanjut" id="pendidikan_lanjut" class="form-control"
                                   value="{{ old('pendidikan_lanjut', $alumni->pendidikan_lanjut) }}">
                        </div>

                        <div class="mb-3">
                            <label for="prestasi" class="form-label fw-semibold">Prestasi</label>
                            <input type="text" name="prestasi" id="prestasi" class="form-control"
                                   value="{{ old('prestasi', $alumni->prestasi) }}">
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('alumni') }}" class="btn btn-secondary px-4">
                                <i class="bi bi-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save"></i> Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

</body>
</html>
