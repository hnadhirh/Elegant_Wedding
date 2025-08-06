<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Gallery - Elegant Weddings</title>
  <script src="https://cdn.tailwindcss.com"></script>
  </head>
<body class="bg-pink-50 text-gray-800">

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

  <!-- Gallery -->
  <section class="pt-32 pb-20 container mx-auto text-center">
    <h2 class="text-4xl font-bold text-yellow-700 mb-12">Wedding Inspiration</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
      <img src="img/gallery/gallery1.jpg" class="rounded-lg shadow-lg">
      <img src="img/gallery/gallery2.jpg"  class="rounded-lg shadow-lg">
      <img src="img/gallery/gallery3.jpg"  class="rounded-lg shadow-lg">
      <img src="img/gallery/gallery4.jpg"  class="rounded-lg shadow-lg">
      <img src="img/gallery/gallery5.jpg"  class="rounded-lg shadow-lg">
      <img src="img/gallery/gallery6.jpg"  class="rounded-lg shadow-lg">
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray text-center py-6 shadow-inner">
    <p class="text-gray-700">&copy; 2025 Elegant Weddings Planner. All rights reserved.</p>
  </footer>
</body>
</html>
