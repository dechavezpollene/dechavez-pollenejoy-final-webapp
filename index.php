<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pet Grooming Management System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body{
      margin:0;
      font-family:'Poppins', sans-serif;
      scroll-behavior:smooth;
      background:#fff7fb;
    }

    /* NAVBAR */
    .navbar{
      background:#ff4d88 !important;
      box-shadow:0 3px 10px rgba(0,0,0,0.2);
    }
    .nav-link{
      color:#fff !important;
      font-weight:600;
      margin-right:15px;
      transition:0.3s;
    }
    .nav-link:hover{ color:#ffe2ed !important; }

    /* HERO */
    .hero{
      background:url('assets/images/image.jpg') center/cover no-repeat;
      height:100vh;
      position:relative;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
      color:#fff;
    }
    .hero::before{
      content:"";
      position:absolute;top:0;left:0;right:0;bottom:0;
      background:rgba(0,0,0,0.45);
      backdrop-filter:blur(4px);
    }
    .hero-content{
      position:relative;z-index:2;
      max-width:650px;
      background:rgba(255,255,255,0.15);
      border-radius:22px;
      padding:40px 30px;
      backdrop-filter:blur(6px);
    }
    .hero img{
      width:120px;height:120px;background:white;
      border-radius:50%;padding:8px;margin-bottom:18px;
    }
    .btn-pink{
      background:#ff4d88;color:#fff;
      padding:10px 32px;border-radius:35px;
      font-weight:600;text-decoration:none;
      transition:.3s;display:inline-block;margin:5px;
    }
    .btn-pink:hover{ background:#ff8fb1; }

    /* SECTION */
    .section{
      padding:80px 10%;
      text-align:center;
    }
    .section h2{
      font-weight:700;color:#ff4d88;margin-bottom:20px;
      font-size:2rem;
    }
    .section p{
      font-size:1.05rem;color:#444;max-width:750px;margin:auto;
    }

    #about, #contact, #gallery{
      background:#ffe6f0;
      border-radius:25px;
      margin:50px auto;
      padding:70px 10%;
      width:80%;
      box-shadow:0 4px 15px rgba(0,0,0,0.08);
    }

   /* GALLERY GRID */
.gallery-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
  gap:22px;
  margin-top:30px;
}

.gallery-grid img{
  width:100%;
  height:260px; /* ✅ FIXED UNIFORM HEIGHT */
  object-fit:cover; /* ✅ Keeps image proportion while cropping nicely */
  border-radius:18px;
  box-shadow:0 4px 10px rgba(0,0,0,0.15);
  transition:.3s;
}

.gallery-grid img:hover{
  transform:scale(1.05);
  box-shadow:0 6px 18px rgba(0,0,0,0.25);
}

    /* FOOTER */
    footer{
      text-align:center;padding:18px;background:#ff4d88;color:white;
      margin-top:40px;font-weight:500;
    }
  </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold text-white" href="#">Pet Grooming Management System</a>
    <button class="navbar-toggler bg-light" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li><a class="nav-link" href="#home">Home</a></li>
        <li><a class="nav-link" href="#about">About Us</a></li>
        <li><a class="nav-link" href="#gallery">Gallery</a></li>
        <li><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero" id="home">
  <div class="hero-content">

    <h1 class="fw-bold">Welcome to Pet Grooming</h1>
    <p>Your trusted grooming companion for your fur babies 💗</p>
    <a href="login.php" class="btn-pink">Login</a>
    <a href="register.php" class="btn-pink">Register</a>
  </div>
</section>

<!-- ABOUT -->
<section class="section" id="about">
  <h2>About Us</h2>
  <p>
    We care for your pets like family. Our grooming salon ensures comfort, hygiene,
    and style — providing the best experience for your fur babies. Our system
    allows easy bookings and tracking of grooming history.
  </p>
</section>

<!-- GALLERY / ALBUMS -->
<!-- ✅ GALLERY / ALBUMS SECTION -->
<section class="section" id="gallery">
  <h2>Our Grooming Gallery 🐾</h2>
  <p>Here are some of our adorable and freshly groomed fur babies!</p>

  <div class="gallery-grid">
    <div class="album-card">
      <img src="assets/images/album1.png" alt="Grooming Image 1">
    </div>
    <div class="album-card">
      <img src="assets/images/album2.png" alt="Grooming Image 2">
    </div>
    <div class="album-card">
      <img src="assets/images/album3.png" alt="Grooming Image 3">
    </div>
    
  </div>
</section>


<!-- CONTACT -->
<section class="section" id="contact">
  <h2>Contact Us</h2>
  <p>📍 Calapan City, Oriental Mindoro</p>
  <p>📞 0906 710 7405</p>
  <p>📧 support@petgrooming.com</p>
</section>

<!-- FOOTER -->
<footer>
  &copy; <?php echo date('Y'); ?> Pet Grooming Management System | Developed by <strong>De Chavez, Pollene Joy M.</strong>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
