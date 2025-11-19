<!-- Tombol Edit (pindah ke halaman edit) -->
<a href="{{ route('alumni.edit', $alumni->id) }}" class="btn btn-sm btn-warning">Edit</a>

<!-- Tombol Hapus -->
<form action="{{ route('alumni.destroy', $alumni->id) }}" method="POST" class="d-inline">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</button>
</form>
