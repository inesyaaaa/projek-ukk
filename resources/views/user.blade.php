<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Oemar Bakrie School</title>
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('fontawesome-free-6.7.2-web/css/all.css') }}">

  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
   /* Navbar brand */
  .navbar {
  position: fixed;      /* Menempel di posisi tertentu (tidak ikut scroll) */
  top: 0;               /* Menempel di bagian atas */
  left: 0;
  width: 100%;          /* Lebar penuh agar pas di layar */
  z-index: 1000;        /* Agar tidak tertutup elemen lain */
}

    .navbar-brand {
      font-weight: 700;
      font-size: 1.5rem;
      color: #0a1c4a;
      
    }
    .navbar-brand:hover {
      color: #0a1c4a;
    }

    /* Hero section */
    .hero {
      position: relative;
      background: url('../img/sekolahelit.jpg') center center/cover no-repeat;
      height: 400px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      text-align: center;
      padding: 0 20px;
    }
    .hero h1 {
      font-weight: 700;
      font-size: 2.5rem;
      text-shadow: 1px 1px 6px rgba(0,0,0,0.7);
    }
    .hero p {
      margin: 10px 0 20px;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.6);
    }
    .hero .btn {
      border: 2px solid white;
      color: white;
      background: transparent;
      transition: background-color 0.3s, color 0.3s;
    }
    .hero .btn:hover {
      background-color: white;
      color: #0a1c4a;
    }

    /* Highlight bar below hero */
    .highlight-bar {
      background-color: #0a1c4a;
      color: #f3d03e;
      font-style: italic;
      font-weight: 600;
      padding: 10px 0;
      text-align: center;
      font-size: 1rem;
    }

    /* Icons with text section */
    .info-section {
      padding: 40px 15px;
      max-width: 1140px;
      margin: 0 auto;
    }
    .info-item {
      text-align: left;
      padding: 0 15px;
      margin-bottom: 20px;
    }
    .info-item h5 {
      font-weight: 600;
      margin-bottom: 8px;
      display: flex;
      align-items: center;
      gap: 8px;
      color: #0a1c4a;
    }
    .info-item h5 svg {
      color: #0a1c4a;
      font-size: 1.3rem;
    }
    .info-item p {
      color: #555;
      font-size: 0.9rem;
      line-height: 1.4;
    }
    .info-item p a {
      color: #f3d03e;
      text-decoration: none;
      font-weight: 600;
    }
    .info-item p a:hover {
      text-decoration: underline;
    }

    /* Latest news */
    .latest-news {
      max-width: 1140px;
      margin: 40px auto 50px;
      padding: 0 15px;
    }
    .latest-news h4 {
      text-align: center;
      margin-bottom: 30px;
      color: #0a1c4a;
      font-weight: 700;
    }
    .news-card {
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      border-radius: 6px;
      overflow: hidden;
      transition: transform 0.3s;
    }
    .news-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    }
    .news-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
    }
    .news-card-body {
      padding: 15px;
    }
    .news-date {
      position: absolute;
      top: 10px;
      right: 10px;
      background-color: #0a1c4a;
      color: white;
      font-size: 0.85rem;
      padding: 5px 10px;
      border-radius: 20px;
      font-weight: 700;
    }
    .news-title {
      font-weight: 700;
      font-size: 1rem;
      margin-top: 5px;
      text-align: center;
      color: #0a1c4a;
    }

  

    /* Footer */
    footer {
      background-color: #0a1c4a;
      color: #f3d03e;
      padding: 40px 15px 20px;
      font-size: 0.9rem;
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
    footer .footer-section {
      margin-bottom: 20px;
    }
    footer .footer-section img {
      width: 100%;
      max-width: 200px;
      border-radius: 5px;
      margin-top: 10px;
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

  <!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">ALUMNI SMA CAHAYA</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('user') }}">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('data_alumni') }}">Data Alumni</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-dark" href="{{ route('infoloker') }}">Info loker</a>
        </li>

        <!-- Tombol Login + Font Awesome -->
        <li class="nav-item">
          <a href="{{ route('showlogin') }}" class="btn btn-primary px-4 py-2" style="border-radius: 20px;">
            <i class="fa-solid fa-right-to-bracket me-2"></i> Login
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>


  <!-- Hero Section -->
  <section class="hero">
    <div>
      <h1>Welcome to Our School</h1>
      <p>SMA CAHAYA is our best Theme release using material design for Education & Learning Centers.</p>
      <a href="{{ route('ourprogam') }}" class="btn btn-outline-light">Our Programs</a>
    </div>
  </section>

  <!-- Highlight bar -->
  <div class="highlight-bar">
    <strong>SMA CAHAYA</strong> is our best <em>Theme release</em> for <span>Education & Learning Centers.</span>
  </div>

  <!-- Info Section -->
  <section class="info-section row text-center text-md-start">
    <div class="col-md-3 info-item">
      <h5><svg xmlns="" width="20" height="20" fill="currentColor" class="bi bi-building" viewBox="0 0 16 16"><path d="M6.5 15.5v-4h3v4h3v-13h-8v13h2z"/></svg> School Life</h5>
      <p>Welcome to SMA CAHAYA, a versatile Edu theme. Please click and explore; there's lots to see. For more information, Read More a versatile Edu theme. Please click and explore; there's lots to see <a href="#">Read More</a></p>
    </div>
    <div class="col-md-3 info-item">
      <h5><svg xmlns="" width="20" height="20" fill="currentColor" class="bi bi-pi" viewBox="0 0 16 16"><path d="M6 1v14h1v-7h2v7h1V1h-4z"/></svg> Admissions</h5>
      <p>Whether you're new to SMA CAHAYA or looking for more information about school activities, you can find information about admissions and finances. <a href="#">Read More</a></p>
    </div>
    <div class="col-md-3 info-item">
      <h5><svg xmlns="" width="20" height="20" fill="currentColor" class="bi bi-kanban" viewBox="0 0 16 16"><path d="M5 3h6v2H5V3zM5 7h6v2H5V7zM5 11h6v2H5v-2z"/></svg> Programs</h5>
      <p>Here at School we support student athletes both on and off the pitch, court, field, and track. For more information on athletic programs, contact us. <a href="#">Read More</a></p>
    </div>
    <div class="col-md-3 info-item">
      <h5><svg xmlns="" width="20" height="20" fill="currentColor" class="bi bi-journal-text" viewBox="0 0 16 16"><path d="M4 5h8v1H4V5zM4 7h8v1H4V7z"/></svg> Campus Life</h5>
      <p>Be the first to know. Stay informed and up to date with the latest breaking news on and off school from athletic news to upcoming events <a href="#">Read More</a></p>
    </div>
  </section>

  <!-- Latest News -->
  <section class="latest-news container">
    <h4>Profile & Motivation</h4>
    <div class="row g-4">
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/karina.jpg" alt="Speeding Up Your Website" />
          <div class="news-date">karina</div>
          <div class="news-card-body">
            <div class="news-title">"Setiap langkah kecil hari ini adalah pondasi besar untuk keberhasilan di masa depan."</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/Go YounJung.jpg" alt="Post With Full Page" />
          <div class="news-date">go younJung</div>
          <div class="news-card-body">
            <div class="news-title">"Harta bisa hilang, tapi ilmu akan selalu tumbuh dan membawamu menuju masa depan yang lebih baik"</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/Shin Eunsoo (1).jpg" alt="Post With Thumbnail Image" />
          <div class="news-date">shin eunsoo</div>
          <div class="news-card-body">
            <div class="news-title">"Belajar hari ini, panen kesuksesan esok hari. Setiap lembar buku yang kamu baca adalah langkah menuju impianmu."</div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="latest-news container">
    <div class="row g-4">
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/haerin.jpg" alt="Speeding Up Your Website" />
          <div class="news-date">haerin</div>
          <div class="news-card-body">
            <div class="news-title">"Keberhasilan tidak datang karena kamu tahu banyak, tapi karena kamu terus mau tahu lebih. 
              Rasa ingin tahu adalah bahan bakar dari segala kemajuan."</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/minji.jpg" alt="Post With Full Page" />
          <div class="news-date">minji</div>
          <div class="news-card-body">
            <div class="news-title">"Orang sukses bukan yang tak pernah gagal, tapi yang tak pernah menyerah untuk belajar.Setiap jatuh adalah peluang untuk bangkit lebih bijak."</div>
          </div>
        </div>
      </div>
      <div class="col-md-4 position-relative">
        <div class="news-card">
          <img src="../img/sullyon.jpg" alt="Post With Thumbnail Image" />
          <div class="news-date">sullyon</div>
          <div class="news-card-body">
            <div class="news-title">"Jangan berhenti saat lelah, berhentilah saat kamu bangga.
            Karena perjuangan tanpa rasa lelah tak akan pernah melahirkan kemenangan."</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  

  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row text-start">
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">About Us</h5>
          <p>SMA CAHAYA is an educational institution committed to shaping intelligent, disciplined, and future-ready generations.</p>
        </div>
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Latest News</h5>
          <ul class="list-unstyled">
            <li><a href="#">Speeding Up Your Website</a></li>
            <li><a href="#">Post With Full Page</a></li>
            <li><a href="#">Post With Thumbnail Image</a></li>
          </ul>
        </div>
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Documentation</h5>
          <div class="row g-2">
            <div class="col-4"><img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=150&q=80" alt="Doc 1" class="img-fluid rounded" /></div>
            <div class="col-4"><img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&w=150&q=80" alt="Doc 2" class="img-fluid rounded" /></div>
            <div class="col-4"><img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=150&q=80" alt="Doc 3" class="img-fluid rounded" /></div>
          </div>
        </div>
        <div class="col-md-3 footer-section">
          <h5 class="footer-title">Address</h5>
          <address>
            Jl. Kimangun Sarkoro No. 12 Jawa Tengah<br />
            Kodepost: 16124<br />
            Telp : (0251) 12345678<br />
            Email: <a href="mailto:nesyainesya9@gmail.com">nesyainesya9@gmail.com</a>
          </address>
          <div class="social-icons mt-3">
            <a href="#" aria-label="Facebook"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-facebook" viewBox="0 0 16 16"><path d="M8.635 15V8.415h2.423l.362-2.82H8.635V4.412c0-.816.226-1.37 1.397-1.37H11.5V.148A17.617 17.617 0 0 0 9.649 0c-1.995 0-3.357 1.217-3.357 3.45v1.925H4V8.415h2.292V15h2.343Z"/></svg></a>
            <a href="#" aria-label="Twitter"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-twitter" viewBox="0 0 16 16"><path d="M5.026 15c6.038 0 9.341-5 9.341-9.334 0-.14 0-.282-.01-.422A6.676 6.676 0 0 0 16 3.542a6.555 6.555 0 0 1-1.889.518 3.301 3.301 0 0 0 1.447-1.817 6.555 6.555 0 0 1-2.084.797A3.283 3.283 0 0 0 7.875 6.03a9.325 9.325 0 0 1-6.766-3.431 3.283 3.283 0 0 0 1.015 4.381A3.203 3.203 0 0 1 .64 6.575v.041a3.283 3.283 0 0 0 2.632 3.218 3.203 3.203 0 0 1-.865.115 3.23 3.23 0 0 1-.615-.057 3.283 3.283 0 0 0 3.067 2.278A6.588 6.588 0 0 1 0 13.58a9.29 9.29 0 0 0 5.026 1.47"/></svg></a>
            <a href="#" aria-label="Instagram"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-instagram" viewBox="0 0 16 16"><path d="M8 3.042c1.65 0 1.85.006 2.499.036.64.03 1.03.134 1.27.225.31.123.533.27.767.505.234.234.38.456.505.767.091.24.195.63.225 1.27.03.65.036.85.036 2.5s-.006 1.85-.036 2.5c-.03.64-.134 1.03-.225 1.27-.123.31-.27.533-.505.767-.234.234-.456.38-.767.505-.24.091-.63.195-1.27.225-.65.03-.85.036-2.5.036s-1.85-.006-2.5-.036c-.64-.03-1.03-.134-1.27-.225a2.36 2.36 0 0 1-.767-.505 1.688 1.688 0 0 1-.505-.767c-.091-.24-.195-.63-.225-1.27-.03-.65-.036-.85-.036-2.5s.006-1.85.036-2.5c.03-.64.134-1.03.225-1.27a2.36 2.36 0 0 1 .505-.767c.234-.234.456-.38.767-.505.24-.091.63-.195 1.27-.225.65-.03.85-.036 2.5-.036zm0-1.042c-1.67 0-1.885.007-2.543.037-.66.03-1.117.135-1.51.288a3.87 3.87 0 0 0-1.41.84 3.87 3.87 0 0 0-.84 1.41c-.153.394-.258.85-.288 1.51-.03.658-.037.874-.037 2.543s.007 1.885.037 2.543c.03.66.135 1.117.288 1.51a3.87 3.87 0 0 0 .84 1.41 3.87 3.87 0 0 0 1.41.84c.394.153.85.258 1.51.288.658.03.874.037 2.543.037s1.885-.007 2.543-.037c.66-.03 1.117-.135 1.51-.288a3.87 3.87 0 0 0 1.41-.84 3.87 3.87 0 0 0 .84-1.41c.153-.394.258-.85.288-1.51.03-.658.037-.874.037-2.543s-.007-1.885-.037-2.543c-.03-.66-.135-1.117-.288-1.51a3.87 3.87 0 0 0-.84-1.41 3.87 3.87 0 0 0-1.41-.84c-.394-.153-.85-.258-1.51-.288-.658-.03-.874-.037-2.543-.037z"/></svg></a>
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
