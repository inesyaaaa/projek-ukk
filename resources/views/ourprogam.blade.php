<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Our Programs – Alumni SMA Cahaya</title>

<!-- BOOTSTRAP ONLINE (CDN) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- FONT AWESOME ONLINE -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        font-family: "Segoe UI", sans-serif;
        background-color: #f4f6fb;
        margin: 0;
        padding-top: 80px;
    }

    /* NAVBAR */
    .navbar {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        background-color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    .navbar-brand {
        font-weight: 700;
        font-size: 1.5rem;
        color: #0a1c4a !important;
    }

    .nav-link {
        color: #000000 !important;
        
    }

    .nav-link:hover,
    .nav-link.active {
        color: #0046a8 !important;
    }

    /* PROGRAM CONTAINER */
    .program-container {
        width: 90%;
        max-width: 900px;
        margin: 40px auto;
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    h2.section-title {
        background-color: #0a1c4a;
        color: #f3d03e;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
        text-align: center;
    }

    /* PROGRAM LIST */
    ol {
        list-style: none;
        padding-left: 0;
    }

    ol li {
        background: #ffffff;
        margin-bottom: 20px;
        padding: 20px 25px;
        border-radius: 12px;
        border-left: 6px solid #0a1c4a;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    ol li:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.12);
    }

    h3 {
        font-size: 20px;
        margin-bottom: 8px;
        color: #0a1c4a;
        font-weight: bold;
    }

    p {
        color: #555;
        margin: 0;
        font-size: 15px;
        line-height: 1.6;
    }

    /* FOOTER */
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
        transition: color 0.3s;
    }

    footer .social-icons a:hover {
        color: white;
    }

    footer .copyright {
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

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="#">ALUMNI SMA CAHAYA</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto gap-3">
          <li class="nav-item"><a class="nav-link" href="{{ route('user') }}">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('data_alumni') }}">Data Alumni</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('infoloker') }}">Info loker</a></li>
          
          <li class="nav-item">
            <a href="{{ route('showlogin') }}" class="btn btn-primary px-4 py-2" style="border-radius: 20px;">
              <i class="fa-solid fa-right-to-bracket me-2"></i> Login
            </a>
          </li>
        </ul>
      </div>
    </div>
</nav>



<!-- CONTENT -->
<div class="program-container">
    <h2 class="section-title">OUR PROGRAMS</h2>

    <ol>
        <li>
            <h3>Alumni Mentorship</h3>
            <p>Pendampingan karier dan pendidikan dari alumni kepada siswa melalui sesi sharing dan mentoring.</p>
        </li>

        <li>
            <h3>Career & Networking Forum</hh3>
            <p>Forum berbagi pengalaman kerja dan membangun jaringan profesional antar alumni.</p>
        </li>

        <li>
            <h3>Alumni Scholarship</h3>
            <p>Beasiswa dari alumni untuk siswa berprestasi yang membutuhkan dukungan finansial.</p>
        </li>

        <li>
            <h3>Community Service</h3>
            <p>Kegiatan sosial alumni seperti donor darah, bakti lingkungan, dan penggalangan bantuan.</p>
        </li>

        <li>
            <h3>Alumni Database</h3>
            <p>Pendataan dan tracer study untuk memantau perkembangan pendidikan dan karier alumni.</p>
        </li>

        <li>
            <h3>Reunion Event</h3>
            <p>Kegiatan reuni angkatan dan reuni akbar untuk mempererat hubungan sesama alumni.</p>
        </li>
    </ol>
</div>



<!-- FOOTER -->
<footer>
    <div class="container">
      <div class="row text-start">
        
        <!-- ABOUT -->
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">About Us</h5>
          <p>SMA CAHAYA is an educational institution committed to shaping intelligent, disciplined, and future-ready generations.</p>
        </div>

        <!-- LATEST NEWS -->
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Latest News</h5>
          <ul class="list-unstyled">
            <li><a href="#">Speeding Up Your Website</a></li>
            <li><a href="#">Post With Full Page</a></li>
            <li><a href="#">Post With Thumbnail Image</a></li>
          </ul>
        </div>

        <!-- DOCUMENTATION -->
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Documentation</h5>
          <div class="row g-2">
            <div class="col-4"><img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=150&q=80" class="img-fluid rounded"></div>
            <div class="col-4"><img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=150&q=80" class="img-fluid rounded"></div>
            <div class="col-4"><img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=150&q=80" class="img-fluid rounded"></div>
          </div>
        </div>

        <!-- CONTACT -->
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Address</h5>
          <address>
            Jl. Kimangun Sarkoro No. 12 Jawa Tengah<br>
            Kodepost: 16124<br>
            Telp : (0251) 12345678<br>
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


</body>
</html>
