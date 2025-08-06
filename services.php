<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Services - Elegant Weddings</title>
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
<body class="text-gray-800">
  <div class="moving-bg">
  <div class="slide">
  <img src="img/service/bg7.jpg" alt="">
  </div>
</div>

</head>
<body class="bg-yellow-50 text-gray-800">
  <div class="moving-bg">
  <div class="slide">
    <img src="img/service/bg6.jpg" alt="">
  </div>
</div>


  <!-- Navbar -->
  <header class="bg-yellow-50 shadow-md fixed w-full z-10">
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

  <!-- Services -->
  <section class="pt-32 pb-20 container mx-auto text-center">
    <h2 class="text-4xl font-bold mb-12" style="color:#d4af37;">Our Theme</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
      <!-- kotak 1 -->
       <div id="box_full" onclick="showOptions('full')" class="cursor-pointer bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
        <h3 class="text-xl font-semibold mb-4">INDIAN</h3>
        <p class="mb-4">Indian type of wedding.</p>
        <p class="font-bold text-lg" style="color:#d4af37;">RM20K-30K</p>
      </div>
      <!-- kotak 2 -->
      <div id="box_dayof" onclick="showOptions('dayof')" class="cursor-pointer bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
        <h3 class="text-xl font-semibold mb-4">MODERN</h3>
        <p class="mb-4">We ensure your big day runs smoothly while you enjoy every moment.</p>
        <p class="font-bold text-lg" style="color:#d4af37;">RM20K-30K</p>
      </div>
      <!-- kotak 3 -->
      <div id="box_custom" onclick="showOptions('custom')" class="cursor-pointer bg-white shadow-lg rounded-xl p-6 hover:shadow-2xl transition">
        <h3 class="text-xl font-semibold mb-4">TRADITIONAL</h3>
        <p class="mb-4">Tailor our services to fit your unique needs and budget.</p>
        <p class="font-bold text-lg" style="color:#d4af37;">RM20k-30k</p>
      </div>
    </div>
  </section>

  <!-- SECTION Indian -->
  <section id="opt_full" class="hidden container mx-auto pt-20 pb-5">
    <input type="hidden" id="package_type" value="full">
    <h2 class="text-3xl font-bold mb-6" style="color:#654321;"> • Dress</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/dress0.jpg" data-group="dress" data-val="full_dress1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress00.jpg" data-group="dress" data-val="full_dress2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress000.jpg" data-group="dress" data-val="full_dress3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
    </div>
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Bridal </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/bridal1.jpg" data-group="bridal" data-val="custom_bridal1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal2.jpg" data-group="bridal" data-val="custom_bridal2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal3.jpg" data-group="bridal" data-val="custom_bridal3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
    </div>
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Catering</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/catering3.jpg" data-group="cat" data-val="full_cat1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
      <img src="img/traditional/catering33.jpg" data-group="cat" data-val="full_cat3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
    </div>

    <div class="text-center mt-10">
      <button onclick="goBooking()" class="px-8 py-3 rounded-lg hover:opacity-90 text-white" style="background-color:#d4af37;">Next</button>
    </div>
  </section>

  <!-- SECTION Modern -->
  <section id="opt_dayof" class="hidden container mx-auto pt-20 pb-5">
    <input type="hidden" id="package_type" value="dayof">
    <h2 class="text-3xl font-bold mb-6" style="color:#654321;">• Dress</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/dress03.jpg" data-group="dress" data-val="day_dress1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress01.jpg" data-group="dress" data-val="day_dress2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress02.jpg" data-group="dress" data-val="day_dress3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
    </div>
    <!-- Bridal -->
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Bridal</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/bridal1.jpg" data-group="bridal" data-val="custom_bridal1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal2.jpg" data-group="bridal" data-val="custom_bridal2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal3.jpg" data-group="bridal" data-val="custom_bridal3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
    </div>
    <!-- Catering -->
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Catering</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
     <img src="img/traditional/catering2.jpg" data-group="cat" data-val="full_cat1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
      <img src="img/traditional/catering22.jpg" data-group="cat" data-val="full_cat3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
    </div>
    <div class="text-center mt-10">
      <button onclick="goBooking()" class="px-8 py-3 rounded-lg hover:opacity-90 text-white" style="background-color:#d4af37;">Next</button>
    </div>
  </section>

  <!-- SECTION Traditional -->
  <section id="opt_custom" class="hidden container mx-auto pt-20 pb-5">
    <input type="hidden" id="package_type" value="custom">
    <h2 class="text-3xl font-bold mb-6" style="color:#654321;">• Dress</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/dress1.jpg" data-group="dress" data-val="custom_dress1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress2.jpg" data-group="dress" data-val="custom_dress2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
      <img src="img/traditional/dress3.jpg" data-group="dress" data-val="custom_dress3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'dress')">
    </div>
    <!-- Bridal -->
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Bridal</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/bridal1.jpg" data-group="bridal" data-val="custom_bridal1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal2.jpg" data-group="bridal" data-val="custom_bridal2" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
      <img src="img/traditional/bridal3.jpg" data-group="bridal" data-val="custom_bridal3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'bridal')">
    </div>
    <!-- Catering -->
    <h2 class="text-3xl font-bold mt-12 mb-6" style="color:#654321;">• Catering</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <img src="img/traditional/catering1.jpg" data-group="cat" data-val="full_cat1" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
      <img src="img/traditional/catering11.jpg" data-group="cat" data-val="full_cat3" class="cursor-pointer border-4 rounded-xl" onclick="selectOption(this, 'cat')">
    </div>
    <div class="text-center mt-10">
      <button onclick="goBooking()" class="px-8 py-3 rounded-lg hover:opacity-90 text-white" style="background-color:#d4af37;">Next</button>
    </div>
  </section>

  <!-- Footer -->
  <footer class="bg-gray text-center py-6 shadow-inner">
    <p class="text-gray-700">&copy; 2025 Elegant Weddings Planner. All rights reserved.</p>
  </footer>

  <script>
    let chosenPackage = ""; 
    let choices = {dress:"", bridal:"", cat:""};

    function showOptions(pkg) {
      chosenPackage = pkg;
      // ubah warna box service
      document.querySelectorAll("[id^='box_']").forEach(b=>{b.classList.remove('gold-bg');})
      document.getElementById('box_'+pkg).classList.add('gold-bg');

      // hide semua section
      ['opt_full','opt_dayof','opt_custom'].forEach(id=>{
        document.getElementById(id).classList.add('hidden');
      });
      document.getElementById('opt_'+pkg).classList.remove('hidden');
      window.scrollTo({ top: document.getElementById('opt_'+pkg).offsetTop, behavior:'smooth' });
    }

    function selectOption(el, group) {
  // clear border group
  document.querySelectorAll("img[data-group='"+group+"']").forEach(img=>{
    img.classList.remove("gold-border");
  });
  el.classList.add("gold-border");
  choices[group] = el.getAttribute('data-val');

  // ===== AUTO SCROLL KE BAWAH =====
  const section = el.closest("section");
  const headings = section.querySelectorAll("h2");
  function selectOption(el, group, pkg) {
  el.classList.add("gold-border");
  choices[group] = el.getAttribute('data-val');

  // hide current step and show next
  if(group === 'dress'){
    document.getElementById('step1_'+pkg).classList.add('hide-step');
    document.getElementById('step2_'+pkg).classList.remove('hide-step');
  }
  else if(group === 'bridal'){
    document.getElementById('step2_'+pkg).classList.add('hide-step');
    document.getElementById('step3_'+pkg).classList.remove('hide-step');
  }
}


  if(group === 'dress' && headings[1]){
    window.scrollTo({ top: headings[1].offsetTop - 80, behavior:'smooth' });
  }
  else if(group === 'bridal' && headings[2]){
    window.scrollTo({ top: headings[2].offsetTop - 80, behavior:'smooth' });
  }
}


    function goBooking(){
      if(!chosenPackage || !choices.dress || !choices.bridal || !choices.cat){
        alert("Please select all 3 before continuing.");
        return;
      }
      window.location.href = `booking.php?pkg=${chosenPackage}&dress=${choices.dress}&bridal=${choices.bridal}&cat=${choices.cat}`;
    }
  </script>

</body>
</html>
