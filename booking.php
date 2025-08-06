<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Elegant Weddings - Home</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="relative bg-cover bg-center text-gray-800"
      style="background-image:url('img/service/bg6.jpg'); background-attachment: fixed;">

  <!-- overlay gelap -->
  <div class="absolute inset-0 bg-black opacity-40 pointer-events-none"></div>

  <!-- semua content page -->
  <div class="relative z-10">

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

    <!-- Form -->
    <section class="pt-32 pb-20 container mx-auto text-center">
      <h1 class="text-4xl mb-6 text-white font-bold">BOOK YOUR WEDDING</h1>
      <form action="save_booking.php" method="POST" class="mx-auto max-w-md bg-white bg-opacity-80 p-8 rounded-lg">
        <label>Name:</label><br>
        <input type="text" name="name" required class="border p-2 w-full"><br><br>

        <label>Wedding Date:</label><br>
        <input type="date" name="date" required class="border p-2 w-full"><br><br>

        <label>Preferred Time:</label><br>
        <input type="radio" id="slot1" name="time_slot" value="11am-4pm" required>
        <label for="slot1">11 AM - 4 PM</label><br>
        <input type="radio" id="slot2" name="time_slot" value="6pm-11pm">
        <label for="slot2">6 PM - 11 PM</label><br><br>

        <label>Location / Venue:</label><br>
        <select name="venue" required class="border p-2 w-full">
          <option value="">-- Choose Venue --</option>
          <option value="Dewan Sri Cinta">Dewan Sri Cinta</option>
          <option value="Grand Ballroom Hotel A">Grand Ballroom Hotel A</option>
          <option value="Garden Hall Elegant">Garden Hall Elegant</option>
          <option value="Outdoor Beach Setup">Outdoor Beach Setup</option>
        </select>
        <br><br>

        <label>Guests (Pax):</label><br>
        <input type="number" name="pax" required class="border p-2 w-full"><br><br>

        <button type="submit"
                class="px-6 py-3 bg-yellow-700 hover:bg-yellow-900 rounded-lg font-semibold text-white w-full">
          Submit Booking
        </button>
      </form>
      <a href="services.php"
       class="mt-4 inline-block text-sm text-yellow-500 underline hover:text-yellow-700">
      ← Back to Theme Selection
    </a>
    </section>

    <!-- Footer -->
    <footer class="bg-gray bg-opacity-90 text-center py-6 shadow-inner">
      <p class="text-gray-700">&copy; 2025 Elegant Weddings Planner. All rights reserved.</p>
    </footer>

  </div> <!-- end content wrapper -->

</body>
</html>
