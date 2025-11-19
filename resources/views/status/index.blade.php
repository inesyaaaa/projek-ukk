<!DOCTYPE html>
<html>
<head>
    <title>Status Alumni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }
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
        .card-header {
            background: #0a1c4a;
            color: white;
        }
    </style>
</head>

<body>

<div class="d-flex min-vh-100">

    <!-- SIDEBAR -->
    <aside class="sidebar p-3 bg-white shadow-sm d-flex flex-column">
        <div class="d-flex align-items-center mb-4">
            <div class="sidebar-logo me-2 bg-primary text-white fw-bold rounded-circle d-flex justify-content-center align-items-center"
                style="width:35px;height:35px;">H</div>
            <span class="fw-bold fs-5">SMA CAHAYA</span>
        </div>

        <ul class="nav flex-column mb-auto">
            <li><a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-grid me-2"></i>Dashboard</a></li>
            <li><a href="{{ route('alumni') }}" class="nav-link"><i class="bi bi-person-lines-fill me-2"></i>Data Alumni</a></li>
            <li><a href="{{ route('angkatan') }}" class="nav-link"><i class="fa-solid fa-calendar-days me-2"></i>Data Angkatan</a></li>
            <li><a href="{{ route('status.index') }}" class="nav-link active"><i class="fa-solid fa-briefcase me-2"></i>Status Alumni</a></li>
            <li><a href="{{ route('users.index') }}" class="nav-link"><i class="fa-solid fa-gear me-2"></i>User Management</a></li>
        </ul>
        <hr>
    </aside>

    <!-- CONTENT -->
    <main class="flex-grow-1 p-4">

        <div class="card shadow">
            <div class="card-header">
                <h4 class="mb-0">Status Alumni</h4>
            </div>

            <div class="card-body">

                @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <a href="{{ route('status.create') }}" class="btn btn-primary mb-3">
                    <i class="fa fa-plus"></i> Tambah Status
                </a>

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th>Tahun Lulus</th>
                            <th width="200px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($statuses as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->status }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>{{ $item->tahun_lulus }}</td>

                            <td>
                                <a href="{{ route('status.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fa fa-edit"></i> Edit
                                </a>

                                <form action="{{ route('status.destroy', $item->id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </main>
</div>

</body>
</html>
