<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elegant Weddings - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
   <style>
  .hide-step { display:none; }
  </style>

  <style>
    .gold-bg { background-color: #d4af37; color:white; }
    .gold-border { border-color:#d4af37; }
    body{background-color:#fefcf7;}
  </style>
  <style>
/* container full screen */
.moving-bg {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  overflow: hidden;
  z-index: -1;
}

.moving-bg .slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 400%; /* 4 gambar */
  height: 100%;
  display: flex;
  animation: movebg 40s linear infinite;
}

.moving-bg .slide img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

@keyframes movebg {
  0% { transform: translateX(0); }
  100% { transform: translateX(-75%); }
}
</style>

</head>
<body class="bg-yellow-50 text-gray-800">
  <div class="moving-bg">
  <div class="slide">
    <img src="img/home/bg1.jpg" alt="">
    <img src="img/home/bg2.jpg" alt="">
    <img src="img/home/bg3.jpg" alt="">
    <img src="img/home/bg4.jpg" alt="">
  </div>
</div>


  <!-- Navbar -->
  <header class="bg-white shadow-md fixed w-full z-10">
    <div class="container mx-auto flex justify-between items-center p-4">
      <h1 class="text-2xl font-bold" style="color:#d4af37;">Elegant Weddings</h1>
      <nav>
          <ul class="flex gap-6 text-lg">
          <li><a href="index.php" class="hover:text-yellow-600">Home</a></li>
          <li><a href="about.php" class="hover:text-yellow-600">About</a></li>
          <li><a href="services.php" class="hover:text-yellow-600">Services</a></li>
          <li><a href="gallery.php" class="hover:text-yellow-600">Gallery</a></li>
          <li><a href="contact.php" class="hover:text-yellow-600">Contact</a></li>
          <li><a href="admin.php" class="hover:text-yellow-600">Admin</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="h-screen flex items-center justify-center bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1529636520954-1c8a9c2a1f6f?auto=format&fit=crop&w=1600&q=80');">
    <div class="bg-black bg-opacity-40 p-8 rounded-xl text-center text-white">
      <h2 class="text-5xl font-bold mb-4">Your Elegant Wedding,Perfectly Planned</h2>
      <p class="mb-6 text-lg">Let us make your big day magical and stress-free.</p>
      <a href="services.php" class="px-6 py-3 bg-yellow-700 hover:bg-yellow-500 rounded-lg font-semibold">Explore Services</a>
    </div>
  </section>

  <!-- Services Preview -->
  <section class="py-20 container mx-auto text-center">
    <h3 class="text-3xl font-bold text-yellow-300 mb-12">Our Services</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
        <img src="img/home/location.jpg" alt="Venue" class="rounded-lg mb-4">
        <h4 class="text-xl font-semibold mb-2">Location</h4>
        <p>We help you choose the perfect location for your special day.</p>
      </div>
      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
        <img src="img/home/theme.jpg" alt="Decoration" class="rounded-lg mb-4">
        <h4 class="text-xl font-semibold mb-2">Theme</h4>
        <p>Include bridal, dress & catering.</p>
      </div>
      <div class="bg-white shadow-lg rounded-xl p-6 hover:shadow-xl transition">
        <img src="img/home/photo.jpg" alt="Photography" class="rounded-lg mb-4">
        <h4 class="text-xl font-semibold mb-2">Photography</h4>
        <p>Every theme has Photography session for our beautiful partner.</p>
      </div>
    </div>
    <div class="mt-10">
      <a href="services.php" class="px-6 py-3 bg-yellow-700 hover:bg-yellow-500 rounded-lg text-white font-semibold">See All Theme</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-white text-center py-6 shadow-inner">
    <p class="text-gray-600">&copy; 2025 Elegant Weddings Planner. All rights reserved.</p>
  </footer>

</body>
</html>
