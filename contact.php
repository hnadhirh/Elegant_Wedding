<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Contact - Elegant Weddings</title>
  <script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-yellow-900 text-gray-500">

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

  <!-- Contact -->
  <section class="pt-32 pb-20 container mx-auto text-center">
    <h2 class="text-4xl font-bold text-yellow-50 mb-8">Get in Touch</h2>
    <p class="mb-6 text-yellow-50">We would love to hear from you! Fill out the form below and we’ll get back to you soon.</p>
    <form class="max-w-lg mx-auto bg-white shadow-lg rounded-xl p-8 space-y-4">
      <input type="text" placeholder="Your Name" class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400" required>
      <input type="email" placeholder="Your Email" class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400" required>
      <textarea placeholder="Your Message" class="w-full p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400" rows="4" required></textarea>
      <button type="submit" class="w-full py-3 bg-yellow-900 hover:bg-yellow-800 text-white font-bold rounded-lg">Send Message</button>
    </form>
  </section>

  <!-- Footer -->
  <footer class="bg-gray text-center py-6 shadow-inner">
    <p class="text-yellow-50">&copy; 2025 Dream Weddings Planner. All rights reserved.</p>
  </footer>
</body>
</html>
