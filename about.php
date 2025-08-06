<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>About Us - Elegant Weddings</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-yellow-700 text-gray-800">

  <!-- Navbar -->
  <header class="bg-white shadow-md fixed w-full z-10">
    <div class="container mx-auto flex justify-between items-center p-4">
      <h1 class="text-2xl font-bold text-yellow-700">Elegant Weddings</h1>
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

  <!-- About Section -->
  <section class="pt-32 pb-20 container mx-auto">
    <div class="flex flex-col md:flex-row gap-8 items-center">
      <img src="img/about/three.jpg" alt="About Us" class="rounded-xl shadow-lg w-full md:w-1/2">
      <div class="w-full md:w-1/2">
        <h2 class="text-4xl font-bold text-yellow-500 mb-4">Our Story</h2>
        <p class="mb-4">Elegant Weddings was founded with a passion for creating magical and unforgettable celebrations. We believe every wedding should reflect the unique love story of the couple.</p>
        <p class="mb-4">From intimate gatherings to grand celebrations, we have planned weddings of all styles and sizes. With years of experience, we provide expert guidance and creative solutions to make your dream wedding a reality.</p>
        <p>Our mission is simple: to make your wedding day stress-free, beautiful, and full of joy.</p>
      </div>
    </div>
  </section>

  <!-- Team Section -->
  <section class="bg-yellow-700 py-20">
    <div class="container mx-auto text-center">
      <h3 class="text-3xl font-bold text-yellow-500 mb-12">Meet Our Team</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white shadow-lg rounded-xl p-6">
          <img src="img/about/hana.jpg" alt="Planner" class="rounded-full w-32 h-32 mx-auto mb-4 object-cover">
          <h4 class="text-xl font-semibold mb-2">Hana Nadhirah</h4>
          <p>Lead Wedding Planner</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6">
          <img src="img/about/nawal.jpg" alt="Designer" class="rounded-full w-32 h-32 mx-auto mb-4 object-cover">
          <h4 class="text-xl font-semibold mb-2">Aisyah Nawal</h4>
          <p>Event Designer</p>
        </div>
        <div class="bg-white shadow-lg rounded-xl p-6">
          <img src="img/about/aqeela.jpg" alt="Coordinator" class="rounded-full w-32 h-32 mx-auto mb-4 object-cover">
          <h4 class="text-xl font-semibold mb-2">Aqeela Sofea</h4>
          <p>Logistics Coordinator</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray text-center py-6 shadow-inner">
    <p class="text-gray-700">&copy; 2025 Elegant Weddings Planner. All rights reserved.</p>
  </footer>
</body>
</html>
