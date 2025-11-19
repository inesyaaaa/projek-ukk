<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Data Alumni - SMA Cahaya</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

  <style>
    body {
      font-family: "Segoe UI", sans-serif;
      background-color: #f4f6fb;
      margin: 0;
      padding-top: 80px;
    }

    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      background-color: #ffffff !important;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: #0f0f0f !important;
    }

    .nav-link {
      color: #000000 !important;
    }
    .nav-link:hover {
      color: #0046a8 !important;
    }

    .container-main {
      width: 90%;
      max-width: 900px;
      margin: 40px auto;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    h2 {
      background-color: #0f084e;
      color: white;
      padding: 15px;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      margin: 0;
      text-align: center;
    }

    .search-box {
      margin: 15px 0;
      display: flex;
      justify-content: end;
    }

    th {
      background-color: #0a0a8a;
      color: #fff;
    }

    tr:hover {
      background-color: #eef3ff;
    }

    /* Footer */
    footer {
      background-color: #0a1c4a;
      color: #f3d03e;
      padding: 40px 15px 20px;
      font-size: 0.9rem;
      margin-top: 60px;
    }
    footer a {
      color: #f3d03e;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
    footer .footer-title {
      font-weight: 700;
      margin-bottom: 15px;
      font-size: 1.1rem;
    }
    footer .social-icons a {
      color: #f3d03e;
      margin-right: 15px;
      font-size: 1.3rem;
    }
    footer .social-icons a:hover {
      color: white;
    }
    .copyright {
      text-align: center;
      border-top: 1px solid #f3d03e;
      padding-top: 15px;
      font-size: 0.8rem;
      margin-top: 15px;
      color: #f3d03ecc;
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white">
    <div class="container">
      <a class="navbar-brand" href="#">ALUMNI SMA CAHAYA</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-3">
          <li class="nav-item"><a class="nav-link" href="{{ route('user') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="{{ route('data_alumni') }}">Data Alumni</a></li>
           <li class="nav-item"><a class="nav-link active" href="{{ route('infoloker') }}">Info loker</a></li>


          <!-- Tombol Login -->
          <li class="nav-item">
            <a href="{{ route('showlogin') }}" class="btn btn-primary px-4 py-2" style="border-radius: 20px;">
              <i class="fa-solid fa-right-to-bracket me-2"></i> Login
            </a>
          </li>

        </ul>
      </div>
    </div>
  </nav>

  <!-- Konten utama -->
  <div class="container-main">
    <h2>Data Alumni</h2>
    <div class="p-3">
      <div class="search-box">
        <input type="text" id="search" class="form-control w-25" placeholder="Cari nama...">
      </div>

      <table id="alumniTable" class="table table-bordered table-striped text-center align-middle">
        <thead>
          <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Pekerjaan</th>
            <th>Pendidikan Lanjut</th>
            <th>Prestasi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($alumnis as $index => $alumni)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $alumni->nama }}</td>
            <td>{{ $alumni->pekerjaan ?? '-' }}</td>
            <td>{{ $alumni->pendidikan_lanjut ?? '-' }}</td>
            <td>{{ $alumni->prestasi ?? '-' }}</td>
          </tr>
          @empty
          <tr>
            <td colspan="5">Belum ada data alumni.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

 <!-- Footer -->
<footer>
  <div class="container">
    <div class="row text-start">

      <!-- About Us -->
      <div class="col-md-3 footer-section">
        <h5 class="footer-title">About Us</h5>
        <p>SMA CAHAYA is an educational institution committed to shaping intelligent, disciplined, and future-ready generations.</p>
      </div>

      <!-- Useful Links -->
      <div class="col-md-3 footer-section">
        <h5 class="footer-title">Useful Links</h5>
        <ul class="list-unstyled">
          <li><a href="{{ route('user') }}">Home</a></li>
          <li><a href="{{ route('data_alumni') }}">Data Alumni</a></li>
          <li><a href="{{ route('showlogin') }}">Login</a></li>
        </ul>
      </div>

      <!-- Documentation (SEPERTI DI HALAMAN KEDUA) -->
      <div class="col-md-3 footer-section">
        <h5 class="footer-title">Documentation</h5>
        <div class="row g-2">
          <div class="col-4">
            <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=150&q=80"
                 alt="Doc 1" class="img-fluid rounded" />
          </div>
          <div class="col-4">
            <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=150&q=80"
                 alt="Doc 2" class="img-fluid rounded" />
          </div>
          <div class="col-4">
            <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=150&q=80"
                 alt="Doc 3" class="img-fluid rounded" />
          </div>
        </div>
      </div>

      <!-- Contact -->
      <div class="col-md-3 footer-section">
        <h5 class="footer-title">Contact</h5>
        <address>
          Jl. Kimangun Sarkoro No. 12 Jawa Tengah <br>
          Telp : (0251) 12345678 <br>
          Email: <a href="mailto:nesyainesya9@gmail.com">nesyainesya9@gmail.com</a>
        </address>

        <div class="social-icons mt-3">
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>

    </div>

    <div class="copyright">
      &copy; 2025 SMA CAHAYA. All rights reserved.
    </div>
  </div>
</footer>


  <!-- Script pencarian -->
  <script>
    const searchInput = document.getElementById('search');
    const rows = document.querySelectorAll('#alumniTable tbody tr');

    searchInput.addEventListener('input', function() {
      const term = this.value.toLowerCase();
      rows.forEach(row => {
        const match = row.textContent.toLowerCase().includes(term);
        row.style.display = match ? '' : 'none';
      });
    });
  </script>

</body>
</html>
