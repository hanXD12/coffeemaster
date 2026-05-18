<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>MasterCoffee</title>

    <!-- font -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />

    <!-- icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- css -->
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>

<!-- navbar -->
    <nav class="navbar">
      <a href="#" class="navbar-logo">Master<span>Coffee</span></a>

      <div class="navbar-nav">
        <a href="#home">Home</a>
        <a href="#about">Tentang Kami</a>
        <a href="#menu">Menu</a>
        <a href="#contact">Kontak</a>
      </div>

      <div class="navbar-extra">
        <a href="#"><i data-feather="search"></i></a>
        <a href="#"><i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
      </div>
    </nav>
<!-- navbar end -->

<!-- hero section -->
<section class="hero" id="home">
  <main class="content">
    <h1>Secangkir <span>kopi</span> sejuta cerita</h1>
    <p>Hadir dengan pilihan kopi terbaik, tempat yang cozy, dan suasana hangat untuk menemani aktivitas, obrolan santai, hingga waktu bersantai bersama orang terdekat.</p>
    <a href="#" class="cta">Beli Sekarang</a>
  </main>
</section>
<!-- hero section end -->

<!-- about section -->
<section id="about" class="about">
  <h2><span>Tentang </span>Kami</h2>

  <div class="row">
    <div class="about-img">
      <img src="img/kami.jpg" alt="Tentang Kami">
    </div>
    <div class="content">
      <h3>Kenapa Memilih Kami</h3>
      <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Alias magnam accusantium atque possimus, eaque nihil!</p>
      <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Maxime ratione officia tempora est maiores! Incidunt iusto eum neque optio explicabo!</p>
    </div>
  </div>
</section>
<!-- about section end -->
    
<!-- menu section -->
<section id="menu" class="menu">
  <h2><span>Menu </span>CoffeeMaster</h2>
  <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Adipisci odio accusantium asperiores commodi aspernatur aliquid.</p>

<div class="row">
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
  <div class="menu-card">
    <img src="img/kopi/latte art.png" alt="Coffee-Latte" class="menu-card-img">
    <h3 class="menu-card-tittle">
      -Coffee Latte-</h3>
      <p class="menu-card-price">IDR 20K</p>
  </div>
</div>
</section>
<!-- menu section end -->

<!-- contact section -->
<section id="contact" class="contact">
  <h2><span>Kont</span>ak</h2>
  <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Sed, laborum!</p>

<div class="row">
  <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d993.1429878431709!2d104.98046178048303!3d-5.329254625396463!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e4733006174d271%3A0xb5793e06ce5360d9!2sHafiz%20Raka!5e0!3m2!1sid!2sid!4v1779101773719!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" class="map"></iframe>

<form action="">
  <div class="input-grup">
     <i data-feather="user"></i>
    <input type="text" placeholder="nama">
  </div>
  <div class="input-grup">
     <i data-feather="mail"></i>
    <input type="text" placeholder="email">
  </div>
  <div class="input-grup">
     <i data-feather="phone"></i>
    <input type="text" placeholder="NomorHP">
  </div>
<button type="submit" class="btn">Kirim pesan</button>
</form>
  </div>
</section>
<!-- contact section end -->

<!-- footer section  -->
<footer>
  <div class="social">
    <a href="#"><i data-feather="instagram"></i></a>
    <a href="#"><i data-feather="facebook"></i></a>
    <a href="#"><i data-feather="twitter"></i></a>
  </div>

  <div class="link">
    <a href="#home">Home</a>
    <a href="#about">Tentang Kami</a>
    <a href="#menu">Menu</a>
    <a href="#contact">Kontak</a>
  </div>

  <div class="credit">
    <p>created by <a href="">KELOMPOK1</a>. | &copy; 2026</p>
  </div>
</footer>
<!-- footer section end -->

    <!-- icons -->
    <script>
      feather.replace();
    </script>
    <!-- icons -->

    <!-- javascript -->
     <script src="js/scroll.js"></script>
     <script src="js/script.js"></script>
  </body>
</html>