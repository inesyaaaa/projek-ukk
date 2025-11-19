<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f8f9fc;
    }
    .sidebar {
      height: 100vh;
      background: #e91e63;
      color: #fff;
      position: fixed;
      top: 0;
      left: 0;
      width: 240px;
      padding-top: 20px;
    }
    .sidebar a {
      color: #fff;
      display: block;
      padding: 12px 20px;
      text-decoration: none;
      border-radius: 8px;
      margin: 5px 10px;
    }
    .sidebar a:hover, .sidebar a.active {
      background: #d81b60;
    }
    .main-content {
      margin-left: 240px;
      padding: 20px;
    }
    .card-stat {
      border-radius: 15px;
      padding: 20px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    .card-stat i {
      font-size: 2rem;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="px-3">Accusoft</h4>
    <a href="{{ route('admin') }}" class="active"><i class="fa-solid fa-gauge me-2"></i> Dashboard</a>
    <a href="{{ route('karyawan') }}"><i class="fa-solid fa-users me-2"></i> Data karyawan</a>
    <a href="{{ route('tambahdata') }}"><i class="fa-solid fa-folder-open me-2"></i>Tambah data</a>
    <a href="{{ route('profile') }}"><i class="fa-solid fa-user-circle me-2"></i>Profile</a>
    
  </div>
  <!-- Main content -->
  <div class="main-content">
    <!-- Top bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h3>Dashboard</h3>
      <div class="d-flex align-items-center">
        <input type="text" id="tableSearch" class="form-control me-3" placeholder="Search data karyawan...">
        <img src="https://i.pravatar.cc/40" alt="profile" class="rounded-circle">
        
      </div>
    </div>

    <!-- Data Karyawan -->
    <div class="card shadow">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Karyawan</h5>
        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
          <i class="fa fa-plus"></i> Tambah Karyawan
        </button>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped" id="employeeTable">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Nama</th>
              <th>Alamat</th>
              <th>Nomer Telepon</th>
              <th>Jabatan</th>
              <th>Divisi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>ilma nafiah</td>
              <td>Jakarta utara</td>
              <td>085728267926</td>
              <td>Chief Marketing Officer (CMO)</td>
              <td>Divisi Pemasaran (Marketing)</td>
            </tr>
            <tr>
              <td>2</td>
              <td>Siti musa</td>
              <td>Tanggerang selatan</td>
              <td>092782828298</td>
              <td>Staff</td>
              <td>Finance</td>
            </tr>
            <tr>
              <td>3</td>
              <td>Kheysa vina</td>
              <td>Madura</td>
              <td>083839393030</td>
              <td>Account Executive</td>
              <td>Divisi Penjualan (Sales)</td>
              
            </tr>
            <tr>
              <td>4</td>
              <td>go minsi</td>
              <td>Jakarta barat</td>
              <td>0877671916186</td>
              <td>COO (Chief Operating Officer)</td>
              <td>
               Divisi Operasional
              </td>
            </tr>
            <tr>
              <td>5</td>
              <td>Jungwon</td>
              <td>Gresik</td>
              <td>087463738373</td>
              <td>Staff</td>
              <td>Finance</td>
              
            </tr>
            <tr>
              <td>6</td>
              <td>Awing</td>
              <td>Pekalongan</td>
              <td>038737292038</td>
              <td>Staff</td>
              <td>Finance</td>
              
            </tr>
            <tr>
              <td>7</td>
              <td>Asa</td>
              <td>Ngawi</td>
              <td>78302893028</td>
              <td>Staff</td>
              <td>Finance</td>
              
            </tr>
            <tr>
              <td>8</td>
              <td>Carmen</td>
              <td>Semarang</td>
              <td>08756783582</td>
              <td>IT Support</td>
              <td>Divisi Teknologi Informasi (IT)</td>
              
            </tr>
            <tr>
              <td>9</td>
              <td>Mifa</td>
              <td>Poncol</td>
              <td>097667882929</td>
              <td>Divisi Teknologi Informasi (IT)</td>
              <td>Finance</td>
              
            </tr>
            <tr>
              <td>10</td>
              <td>Hessa</td>
              <td>Batang</td>
              <td>088209387273</td>
              <td>Staff</td>
              <td>Finance</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

  </div>


  <!-- Modal Tambah Karyawan -->
  <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Karyawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="addEmployeeForm">
            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" class="form-control" id="nama" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Jabatan</label>
              <input type="text" class="form-control" id="jabatan" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Departemen</label>
              <input type="text" class="form-control" id="departemen" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" class="form-control" id="email" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Search & Add Function -->
  <script>
    // Live Search
    document.getElementById("tableSearch").addEventListener("keyup", function() {
      let value = this.value.toLowerCase();
      let rows = document.querySelectorAll("#employeeTable tbody tr");
      rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(value) ? "" : "none";
      });
    });

    // Tambah Data Karyawan
    document.getElementById("addEmployeeForm").addEventListener("submit", function(e) {
      e.preventDefault();

      let nama = document.getElementById("nama").value;
      let jabatan = document.getElementById("jabatan").value;
      let departemen = document.getElementById("departemen").value;
      let email = document.getElementById("email").value;

      let table = document.querySelector("#employeeTable tbody");
      let rowCount = table.rows.length + 1;

      let newRow = `
        <tr>
          <td>${rowCount}</td>
          <td>${nama}</td>
          <td>${jabatan}</td>
          <td>${departemen}</td>
          <td>${email}</td>
          <td>
            <a href="#" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> Edit</a>
            <a href="#" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i> Delete</a>
          </td>
        </tr>
      `;

      table.insertAdjacentHTML("beforeend", newRow);

      // Reset form & close modal
      document.getElementById("addEmployeeForm").reset();
      let modal = bootstrap.Modal.getInstance(document.getElementById("addEmployeeModal"));
      modal.hide();
    });
  </script>

</body>
</html>

