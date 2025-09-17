<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda Pendaftaran</title>
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: "Poppins", sans-serif;
    }

    body {
      background: #f0f2f5;
      color: #333;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Navbar */
    nav {
      background: #0077b6;
      color: white;
      padding: 12px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    nav .logo {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    nav .logo img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
    }

    nav h1 {
      font-size: 20px;
      letter-spacing: 1px;
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    nav ul li a {
      color: white;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
    }

    nav ul li a:hover {
      color: #ffdd00;
    }

    /* Hero Section */
    .hero {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 50px 20px;
      background: url("pp.jpg") no-repeat center center/cover;
      color: white;
      position: relative;
    }

    .hero::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0, 0, 0, 0.5);
    }

    .hero-content {
      position: relative;
      z-index: 1;
      animation: fadeInUp 1s ease;
    }

    .hero h2 {
      font-size: 2.5rem;
      margin-bottom: 15px;
      text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
    }

    .hero p {
      font-size: 1.1rem;
      margin-bottom: 30px;
      text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
    }

    .hero a {
      text-decoration: none;
      padding: 12px 24px;
      border-radius: 8px;
      font-weight: bold;
      transition: 0.3s;
      margin: 5px;
    }

    .btn-daftar {
      background: #0077b6;
      color: white;
    }

    .btn-daftar:hover {
      background: #023e8a;
      transform: scale(1.05);
    }

    .btn-admin {
      background: #0077b6;
      color: white;
    }

    .btn-admin:hover {
      background: #03045e;
      transform: scale(1.05);
    }

    /* Tentang Section */
    .tentang {
      padding: 50px 20px;
      background: #fff;
      text-align: center;
    }

    .tentang h2 {
      font-size: 2rem;
      color: #0077b6;
      margin-bottom: 20px;
    }

    .tentang p {
      max-width: 900px;
      margin: auto;
      line-height: 1.6;
      font-size: 1rem;
      color: #444;
    }

    .tentang .visi-misi, .tentang .program {
      margin-top: 30px;
      text-align: left;
      max-width: 900px;
      margin-left: auto;
      margin-right: auto;
    }

    .tentang h3 {
      color: #0077b6;
      margin-bottom: 10px;
    }

    .tentang ul {
      margin-left: 20px;
      line-height: 1.8;
    }

    /* Kontak Section */
    .kontak {
      background: #e6f2ff;
      padding: 40px 20px;
      text-align: center;
    }

    .kontak h2 {
      font-size: 1.8rem;
      color: #0077b6;
      margin-bottom: 20px;
    }

    .kontak p {
      font-size: 1rem;
      margin: 5px 0;
    }

    /* Footer */
    footer {
      background: #0077b6;
      color: white;
      text-align: center;
      padding: 10px;
      font-size: 14px;
    }

    /* Animasi */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Media Query untuk tablet */
    @media (max-width: 900px) {
      .container {
        grid-template-columns: 1fr 1fr;
      }
    }

    /* Media Query untuk hp */
    @media (max-width: 600px) {
      nav {
        flex-direction: column;
        align-items: center;
      }

      .container {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>
  <!-- Navbar -->
  <nav>
    <div class="logo">
      <img src="logo.jpg" alt="Logo LPK CTI">
      <h1>LPK CTI</h1>
    </div>
    <ul>
      <li><a href="#">Beranda</a></li>
      <li><a href="../program cti/pendaftaran/index.php">Pendaftaran</a></li>
      <li><a href="../program cti/admin/login_admin.php">Admin</a></li>
    </ul>
  </nav>

  <!-- Hero -->
  <section class="hero">
    <div class="hero-content">
      <h2>Selamat Datang di Website Pendaftaran</h2>
      <p>Daftarkan diri Anda sekarang untuk bergabung bersama kami di LPK CTI.</p>
      <a href="../program cti/pendaftaran/index.php" class="btn-daftar">Daftar Sekarang</a>
    </div>
  </section>

  <!-- Tentang LPK -->
  <section class="tentang">
    <h2>Tentang LPK CTI Ciamis</h2>
    <p>
      LPK CTI Ciamis adalah lembaga pelatihan kerja yang berkomitmen untuk mencetak sumber daya manusia 
      yang terampil, profesional, dan siap kerja. Kami menyediakan berbagai program pelatihan, mulai dari 
      keterampilan teknis hingga pengembangan soft skill, sesuai kebutuhan industri dan dunia kerja modern.
    </p>

    <div class="visi-misi">
      <h3>Visi</h3>
      <p>
        Menjadi lembaga pelatihan kerja terdepan di Kabupaten Ciamis yang mampu menghasilkan lulusan 
        berkualitas, kompeten, dan siap bersaing di dunia kerja nasional maupun internasional.
      </p>

      <h3>Misi</h3>
      <ul>
        <li>Menyelenggarakan program pelatihan yang relevan dengan kebutuhan pasar kerja.</li>
        <li>Meningkatkan kompetensi tenaga instruktur agar dapat memberikan pelatihan berkualitas.</li>
        <li>Membangun kerjasama dengan dunia usaha dan industri untuk penempatan kerja peserta.</li>
        <li>Memberikan layanan pelatihan yang terjangkau dan bermanfaat bagi masyarakat.</li>
      </ul>
    </div>

    <div class="program">
      <h3>Program Pelatihan</h3>
      <ul>
        <li>Pelatihan Komputer & IT Dasar</li>
        <li>Pelatihan Desain Grafis & Multimedia</li>
        <li>Pelatihan Administrasi Perkantoran</li>
        <li>Pelatihan Bahasa Inggris & Jepang</li>
        <li>Pelatihan Kewirausahaan & UMKM</li>
      </ul>
    </div>
  </section>

  <!-- Kontak -->
  <section class="kontak">
    <h2>Kontak Kami</h2>
    <p><strong>Alamat:</strong> Jl. Contoh No. 123, Ciamis, Jawa Barat</p>
    <p><strong>Email:</strong> info@lpkcti.ac.id</p>
    <p><strong>Telepon/WhatsApp:</strong> 0812-3456-7890</p>
  </section>

  <!-- Footer -->
  <footer>
    &copy; 2025 LPK CTI Ciamis | Semua Hak Dilindungi
  </footer>
</body>
</html>
