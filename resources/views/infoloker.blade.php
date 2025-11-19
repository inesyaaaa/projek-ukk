<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Info Loker</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Arial;
      background: #eef1f6;
      margin: 0;
      padding-top: 20px; /* untuk navbar fixed */
    }
    .container {
      max-width: 1000px;
      margin: auto;
      padding: 25px;
    }

    /* NAVBAR */
    .navbar {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 40px;
    }
    .navbar-brand {
      font-size: 1.6rem;
      font-weight: bold;
      color: #0a1c4a;
    }
    .navbar-links a {
      margin-left: 20px;
      text-decoration: none;
      color: #0a1c4a;
      font-size: 1rem;
      font-weight: 500;
      transition: .3s;
    }
    .navbar-links a:hover {
      color: #2563eb;
    }

    /* HEADER */
    header h1 {
      margin: 0;
      font-size: 34px;
      font-weight: 700;
    }

    /* CARD */
    .job-card {
      background: #fff;
      padding: 22px;
      border-radius: 14px;
      margin-bottom: 18px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
      transition: transform .15s ease, box-shadow .15s ease;
      border-left: 6px solid #2563eb;
    }
    .job-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    }

    .job-title {
      font-size: 22px;
      font-weight: 700;
      margin-bottom: 6px;
    }
    .job-meta {
      color: #666;
      font-size: 14px;
      margin-bottom: 12px;
    }
    .job-desc {
      font-size: 15px;
      line-height: 1.5;
      color: #333;
    }

    /* FOOTER */
    footer {
      background: #0a1c4a;
      color: #f3d03e;
      padding: 40px 20px;
      margin-top: 40px;
    }
    footer h3 {
      margin-top: 0;
      font-size: 1.3rem;
    }
    footer p, footer a {
      font-size: .9rem;
      color: #f3d03e;
      text-decoration: none;
    }
    footer a:hover {
      text-decoration: underline;
    }
    .footer-columns {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }
    .copyright {
      text-align: center;
      border-top: 1px solid #f3d03e;
      margin-top: 20px;
      padding-top: 20px;
      font-size: .8rem;
    }
  </style>
</head>
<body>

<!-- Header Card -->
<div class="header-card" style="max-width:1000px;margin:40px auto 0;background:#ffffff;padding:25px 30px;border-radius:14px;box-shadow:0 4px 12px rgba(0,0,0,0.1);border-left:6px solid #2563eb;">
  <h1 style="margin:0;font-size:26px;font-weight:700;color:#0a1c4a;">📢 Info Loker Terbaru</h1>
  <p style="margin-top:6px;color:#555;font-size:15px;">Temukan lowongan pekerjaan terbaru dengan mudah dan cepat.</p>
</div>

  <!-- NAVBAR -->
  

  <div class="container">
    <header>
      <h1>Info Loker Terbaru</h1>
    </header>

    <!-- JOB LIST -->
    <div class="job-card">
      <div class="job-title">Frontend Developer</div>
      <div class="job-meta">PT Maju Jaya • Jakarta • Full-time • Rp 8–12jt</div>
      <div class="job-desc">Mengembangkan UI modern menggunakan HTML, CSS, dan React.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Backend Engineer</div>
      <div class="job-meta">Startup Keren • Remote • Full-time • Rp 10–18jt</div>
      <div class="job-desc">Membangun API, otentikasi, dan sistem database.</div>
    </div>

    <div class="job-card">
      <div class="job-title">UI/UX Designer</div>
      <div class="job-meta">Digital Lab • Bandung • Full-time • Rp 6–10jt</div>
      <div class="job-desc">Mendesain antarmuka aplikasi mobile dan web menggunakan Figma.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Content Creator</div>
      <div class="job-meta">Media Indo • Surabaya • Full-time • Rp 4–7jt</div>
      <div class="job-desc">Membuat konten kreatif untuk social media dan editing video.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Admin Marketplace</div>
      <div class="job-meta">TokoKita • Bekasi • Full-time • Rp 3–5jt</div>
      <div class="job-desc">Mengelola pesanan, chat pelanggan, dan upload produk.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Social Media Specialist</div>
      <div class="job-meta">Brand X • Jakarta • Full-time • Rp 5–8jt</div>
      <div class="job-desc">Mengatur strategi konten, analisis insight, dan branding sosmed.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Warehouse Staff</div>
      <div class="job-meta">Logistik Sentral • Depok • Full-time • Rp 3–4.5jt</div>
      <div class="job-desc">Packing, sortir barang, cek inventaris gudang.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Customer Service</div>
      <div class="job-meta">GoService • Remote • Full-time • Rp 4–6jt</div>
      <div class="job-desc">Melayani chat pelanggan dan membuat laporan harian.</div>
    </div>

    <div class="job-card">
      <div class="job-title">Graphic Designer</div>
      <div class="job-meta">Studio Kreatif • Yogyakarta • Full-time • Rp 4–7jt</div>
      <div class="job-desc">Membuat desain poster, banner, feed IG, dan branding.</div>
    </div>

    <div class="job-card">
      <div class="job-title">IT Support</div>
      <div class="job-meta">TechSolusi • Jakarta • Full-time • Rp 5–7jt</div>
      <div class="job-desc">Maintenance komputer, instalasi software, dan troubleshooting jaringan.</div>
    </div>

  </div>

  <!-- FOOTER -->
  


</body>
</html>
