<!DOCTYPE html>
<html>
<head>
    <title>Edit Alumni</title>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
      <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

</head>
<body class="p-4 bg-light">

<div class="container">
    <h2 class="mb-4 text-center">✏️ Edit Data Alumni</h2>

    <form action="{{ route('alumni.update', $alumni->id) }}" method="POST" class="card p-3 shadow-sm">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $alumni->nama }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" value="{{ $alumni->pekerjaan }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Pendidikan Lanjut</label>
            <input type="text" name="pendidikan_lanjut" value="{{ $alumni->pendidikan_lanjut }}" class="form-control">
        </div>

        <div class="mb-3">
            <label>Prestasi</label>
            <input type="text" name="prestasi" value="{{ $alumni->prestasi }}" class="form-control">
        </div>

        <div class="text-end">
            <a href="{{ route('alumni.destroy') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
    </form>
</div>

</body>
</html>


