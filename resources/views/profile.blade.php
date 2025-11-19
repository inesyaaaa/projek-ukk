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
    .profile-card {
      border-radius: 15px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      text-align: center;
    }
    .profile-card img {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      margin-bottom: 15px;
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
     
    </div>

   <!-- Profile Card Besar -->
<div class="row mb-4">
  <div class="col-12">
    <div class="profile-card text-white" 
         style="background: linear-gradient(135deg, #e8e9ec, #ff61b0);">
      <div class="d-flex flex-column flex-md-row align-items-center p-4">
        <img src="profile.jpg" alt="Profile" class="me-md-4 mb-3 mb-md-0" style="width:150px; height:150px; border:4px solid #fff;">
        <div>
          <h3 class="mb-1">Kurnia Tri Dwi Inesya</h3>
          <p class="mb-2"><i class="fa-solid fa-envelope"></i> nesyainesya@gmail.com</p>
          <p class="mb-3"><i class="fa-solid fa-phone"></i> +62 812-3456-7890</p>
          <a href="#" class="btn btn-light btn-sm"><i class="fa fa-edit"></i> Edit Profile</a>
        </div>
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
