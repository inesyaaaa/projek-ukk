<!DOCTYPE html>
<html>
<head>
    <title>Tambah Status Alumni</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Status Alumni</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('status.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Alumni</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-control" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Kuliah">Kuliah</option>
                        <option value="Bekerja">Bekerja</option>
                        <option value="Wirausaha">Wirausaha</option>
                        <option value="Tidak bekerja">Tidak bekerja</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Nama kampus / perusahaan">
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Lulus</label>
                    <input type="text" name="tahun_lulus" class="form-control" placeholder="Misal: 2022">
                </div>

                <a href="{{ route('status.index') }}" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>

            </form>

        </div>
    </div>

</div>

</body>
</html>
