<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Hireism Dashboard</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
   <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
   <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">
   
</head>
<style>
    body {
  font-family: 'Poppins', sans-serif;
  background-color: #f8f9fc;
}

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

/* Gradient Card */
.gradient-card {
  background: linear-gradient(135deg, #5c6bc0, #3949ab);
  border-radius: 15px;
}

/* Hire cards */
.hire-card {
  background: #fff;
  padding: 35px;
  border-radius: 15px;
  width: 250px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
  transition: 0.3s;
}
.hire-card:hover {
  transform: translateY(-5px);
}
.hire-card .icon {
  width: 40px;
  height: 40px;
  margin: 0 auto;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 18px;
}

/* Right Panel */
.right-panel {
  width: 300px;
  box-shadow: -5px 0 15px rgba(0, 0, 0, 0.05);
}

</style>
<body>
  <div class="d-flex flex-row min-vh-100 bg-light">

    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column p-3 bg-white shadow-sm">
      <div class="d-flex align-items-center mb-4">
        <div class="sidebar-logo me-2 bg-primary text-white fw-bold rounded-circle d-flex justify-content-center align-items-center" style="width:35px;height:35px;">H</div>
        <span class="fw-bold fs-5">SMA CAHAYA</span>
      </div>
      <ul class="nav flex-column mb-auto">
        <li class="nav-item"><a href="#" class="nav-link active"><i class="fa-solid fa-grip me-2"></i>Dashboard</a></li>
        <li><a href="{{ route('alumni') }}" class="nav-link"><i class="fa-solid fa-user me-2"></i>Data Alumni</a></li>
        <li><a href="#" class="nav-link"><i class="fa-solid fa-calendar-days me-2"></i>Data Angkatan</a></li>
        <li><a href="#" class="nav-link"><i class="fa-solid fa-gear me-2"></i>User Mangement</a></li>
    
      </ul>
      <hr>
      <a href="{{ route('showlogin') }}" class="nav-link text-muted"><i class="bi bi-box-arrow-left me-2"></i>Logout</a>
    </aside>

    <!-- Main content -->
    <main class="flex-grow-1 p-4">
      <!-- Header -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center w-50">
          <input type="text" class="form-control rounded-pill me-2" placeholder="Search something...">
         
        </div>
        <div class="d-flex align-items-center">
          <span class="fw-semibold">SMA CAHAYA</span>
        </div>
      </div>

      <!-- Greeting Card -->
      <div class="card gradient-card text-white border-0 mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <h5>dashboard</h5>
            <p><strong>welcome</strong> admin</p>
            <button class="btn btn-light btn-sm text-primary fw-semibold">View Applicants</button>
          </div>
         
        </div>
      </div>

      <!-- Need to Hire -->
      <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-bold">You Need to Hire</h6>
          <a href="#" class="text-primary small fw-semibold">View All</a>
        </div>
        <div class="d-flex gap-5 flex-wrap">
          <div class="hire-card text-center">
            <div class="icon bg-primary-subtle text-primary"><i class="fa-solid fa-users"></i></div>
            <p class="fw-semibold mt-2">Jumlah Alumni</p>
          </div>
          <div class="hire-card text-center">
            <div class="icon bg-danger-subtle text-danger"><i class="fa-solid fa-layer-group"></i></div>
            <p class="fw-semibold mt-2">Alumni Angkatan</p>
          </div>
          <div class="hire-card text-center">
            <div class="icon bg-warning-subtle text-warning"><i class="fa-solid fa-microphone"></i></div>
            <p class="fw-semibold mt-2">Pengumuman Terbaru</p>
          </div>
        </div>
      </div>

      <!-- Recruitment Progress -->
      <div class="card border-0 shadow-sm">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold">DATA ALUMNI</h6>
            <a href="#" class="text-primary small fw-semibold">View All</a>
          </div>
          <table class="table align-middle">
            <thead>
              <tr class="text-secondary small">
                <th>Full Name</th><th>Designation</th><th>Status</th><th></th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Rizky Pratama</td><td>UI/UX Designer</td><td><span class="badge bg-primary">Technical Review</span></td><td><i class="fa-solid fa-building-user"></i></td></tr>
              <tr><td>Ayu Lestari</td><td>Front Developer</td><td><span class="badge bg-warning text-dark">Task Review</span></td><td><i class="fa-solid fa-building-user"></i></td></tr>
              <tr><td>Dimas Nugraha</td><td>PHP Developer</td><td><span class="badge bg-success">Final Interview</span></td><td><i class="fa-solid fa-building-user"></i></i></td></tr>
              <tr><td>Andika Saputra</td><td>Content Designer</td><td><span class="badge bg-danger">Rejected</span></td><td><i class="fa-solid fa-building-user"></i></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </main>

   
  
</body>
</html>
