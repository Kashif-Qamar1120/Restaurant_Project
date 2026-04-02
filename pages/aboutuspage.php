<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>About Us</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <script src="https://cdn.tailwindcss.com"></script>
     <!-- Google Fonts -->
     <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto&display=swap">
    <style>
        .font-heading {
            font-family: 'Playfair Display', serif;
        }
        .font-body {
            font-family: 'Roboto', sans-serif;
        }
    </style>
</head>


<nav>
      <div class="bg-gradient-to-r from-yellow-500 to-orange-500 py-4">
  <!--########## navbar aside######## -->
        <div class="hidden ">
        <div class="nav-background bg-gradient-to-r from-yellow-500 to-orange-500  z-20 mt-[-19px] fixed transition-transform transform -translate-x-full" id="sidebar">
            <div class="mobile-logo p-4">
                <img src="../images/k-logo-removebg-preview.png" alt="Logo" class="w-32">
            </div>
        
            <div id="mobile-nav" class="mobile-nav text-white p-4">
                <div class="cart mb-4">
                    <div class="flex items-center">
                        <img src="./icons/cart-dark.svg" alt="Cart Icon" class="w-6 h-6 mr-2">
                        <a href="#" class="text-white">0 Items - ($0.00)</a>
                    </div>
                </div>
        
                <div class="nav-top mb-4">
                    <ul class="space-y-4">
                        <li><a href="../index.php" class="hover:text-yellow-400">Home</a></li>
                        <li><a href="../pages/aboutuspage.php" class="hover:text-yellow-400">About us</a></li>
                        <li><a href="../pages/productspage.php" class="hover:text-yellow-400">Products</a></li>
                        <li><a href="../pages/Blogspage.php" class="hover:text-yellow-400">Blog</a></li>
                        <li><a href="../pages/Shoppage.php" class="hover:text-yellow-400">Shop</a></li>
                        <li><a href="../pages/Servicespage.php" class="hover:text-yellow-400">Services</a></li>
                        <li><a href="../pages/Contactpage.php" class="hover:text-yellow-400">Contact us</a></li>
                        <li><a href="../pages/" class="hover:text-yellow-400">Log in</a></li>
                        <li><a href="#" class="hover:text-yellow-400">Register</a></li>
                    </ul>
                </div>
        
                <div class="contact flex items-center mb-4">
                    <img src="./icons/call-svgrepo-com.svg" alt="Phone Icon" class="w-4 h-4 mr-2 ">
                    <div>
                        <h5 class="text-md font-semibold">Call us: (+84) 123 456 789</h5>
                        <h6 class="text-sm">E-mail: support@freshmeal.com</h6>
                    </div>
                </div>
        
                <div class="time flex items-center">
                    <img src="./icons/clock.svg" alt="Clock Icon" class="w-4 h-4 mr-2">
                    <div class="mr-2">
                        <h5 class="text-md font-semibold">Working Hours:</h5>
                        <h6 class="text-sm">Mon - Sat (8.00am - 12.00am)</h6>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="nav-trigger p-4 lg:flex lg:justify-end hidden">
            <button id="toggle-btn" class="text-white focus:outline-none">
                <svg id="open-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="4" y1="6" x2="20" y2="6" />
                    <line x1="4" y1="12" x2="20" y2="12" />
                    <line x1="4" y1="18" x2="20" y2="18" />
                </svg>
            </button>
            <button id="close-btn" class="text-white hidden focus:outline-none">
                <svg id="close-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
                </div>
    
 <!-- ##########navbar logo   ########## -->
                <div class="container mx-auto flex justify-between items-center">
                        <div class="flex items-center space-x-4">
                            <img src="../icons/call-svgrepo-com.svg" alt="Phone" class="w-6 h-6 ml-2 ">
                            
                            <div>
                                <h5 class="text-lg font-semibold">Call US: (+84) 123 456 789</h5>
                                <h6 class="text-sm text-gray-600">E-mail : support@freshmeal.com</h6>
                            </div>
                        </div>
            
                        <div class="flex items-center justify-center">
                            <!-- <img src="./icons/logo.svg" alt="Logo" class="h-10"> -->
                             <img src="../images/k-logo-removebg-preview.png " class="h-26 w-32" alt="">
                        </div>
            
                        <div class="flex items-center space-x-4">
                            <img src="../icons/clock-eight-svgrepo-com.svg" alt="Clock" class="w-6 h-6">
                            <div class="p-2 ">
                                <h5 class="text-lg font-semibold">Working Hours:</h5>
                                <h6 class="text-sm text-gray-600">Mon - Sat (8.00am - 12.00am)</h6>
                            </div>
                        </div>
                </div>

 <!-- ##########navbar buttons########## -->
                <div class="bg-gradient-to-r from-yellow-500 to-orange-500 shadow-lg flex ">

                    <div class="container mx-auto flex space-x-6 py-4 ">
                        <a href="../index.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white font-semibold px-3 py-2 rounded transition duration-300  rounded-xl border-2 mx-2">Home</a>
                        
                        
                        <!-- <a href="./pages/Productspage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Products</a> -->
                        <a href="../pages/category.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Category</a>
                        <a href="../pages/Blogspage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Blog</a>
                        
                        <a href="../pages/Servicespage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Services</a>
                        <!-- <a href="./pages/Gallerypage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Gallery</a> -->
                        <a href="../pages/aboutuspage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">About us</a>
                        <a href="../pages/Contactpage.php" class="text-gray-800 hover:bg-yellow-500 hover:text-white px-3 py-2 rounded transition duration-300 rounded-xl border-2">Contact us</a>
                       
                        <!-- ###search#####3 -->
                        <div class="flex flex-col md:flex-row items-center bg-white rounded-lg shadow-md rounded transition ">
                            <input type="email" placeholder="Search your Menu" class="px-4 py-3 flex-grow focus:outline-none rounded-md text-gray-700 w-64">
                            <button class="btn bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-2 py-2 mt-4 md:mt-0 md:ml-2 mr-2 rounded-md hover:bg-blue-700 transition-all transform hover:scale-105 shadow-md">
                                Search 
                            </button>
                        </div>
                      
                    </div>
 <!-- ############login logo########### -->
                <div class="flex ">
                    <?php  
                            
                            if (isset($_SESSION['signup_name'])) : ?>

                        <div class="  h-8 rounded-lg flex items-center justify-center">
                            
                        <div>
                            <a href="./SignOut.php">  <button class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs rounded-md shadow-lg hover:from-yellow-500 hover:to-orange-600 transition duration-200  border-4 border-white w-14 h-8 mt-10 font-semibold">
                              Sign Out
                            </button></a>
                        </div>

                    <div class=" m-4">
                        
                        <button type="button" class="mt-8 relative flex rounded-full bg-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                            
                            <img class=" h-12 w-16 rounded-full border-2 border-white" src="../images/kpic2.JPG" alt="">
                        </button>
                       
                    </div>

                            <?php else: ?>
                            <a href="./SignUP.php">  <button class="mr-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs rounded-md shadow-lg hover:from-yellow-500 hover:to-orange-600 transition duration-200  border-4 border-white w-14 h-8 mt-6 font-semibold">
                                Sign Up
                              </button></a>
                              <?php endif; ?>
                    </div>
                    </div>

                </div>

                </div>
            

</nav>
        
    
          


<body class="bg-gray-50">
<!-- About Section -->
<section id="about" class="py-16 bg-gray-50">

<div class="container mx-auto text-center mb-8 py-10" data-aos="fade-up">
        <!-- Title -->
        <h2 class="font-heading text-3xl md:text-4xl font-bold text-gray-800">About Us</h2>
        <!-- Description -->
        <p class="font-body text-lg text-gray-600 mt-2">
            <span>Learn More</span>
            <span class="text-red-500">About Us</span>
        </p>
    </div>

  <!-- Content -->
  <div class="container mx-auto">
    <div class="grid lg:grid-cols-2 gap-8">

      <!-- Left Column (Image and Contact) -->
      <div class="space-y-6 ml-4" data-aos="fade-up" data-aos-delay="100">
        <img src="../images/about.jpg" alt="About Image" class="w-full h-auto rounded-md shadow-md mb-6">
        <div class="text-center bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-6 rounded-md">
          <h3 class="text-2xl font-semibold"><a href="../pages/booktable.php">Book a Table Now</h3>
          <p class="mt-2 text-lg">+1 5589 55488 55</p></a>
        </div>
      </div>

      <!-- Right Column (Text Content) -->
      <div data-aos="fade-up" data-aos-delay="250">
        <div class="space-y-6 text-gray-700 mr-4">

          <p class="italic text-lg">
          Welcome to Savor, where we take pride in offering an exceptional culinary experience. At the heart of our restaurant is a commitment to serving only the freshest, locally sourced ingredients, carefully selected to ensure every dish bursts with flavor
          </p>

          <!-- Bullet List -->
          <ul class="space-y-4">
            <li class="flex items-start">
              <i class="bi bi-check-circle-fill text-green-500 mr-2"></i>
              <span> Established in 2005, [Restaurant Name] has been committed to offering a wide variety of international cuisines with a local twist. What started as a small family business has grown into a beloved establishment known for its quality and warmth.</span>
            </li>
            
            <li class="flex items-start">
              <i class="bi bi-check-circle-fill text-green-500 mr-2"></i>
              <span>Our mission is to serve delicious food that brings people together. We strive to maintain a cozy and friendly atmosphere where our guests feel at home. Our vision is to become a top destination for food lovers around the globe.</span>
            </li>
          </ul>

<div class="relative mt-6">
<video width="600" height="400"  autoplay loop muted  class="w-[420px] h-auto rounded-md shadow-md mx-auto">
        <source src="../video/11654904-uhd_3840_2160_50fps.mp4" type="video/mp4">
        <source src="video.webm" type="video/webm">
    </video>
  <!-- <img src="../images/about-2.jpg" alt="About Image 2" class="w-[420px] h-auto rounded-md shadow-md mx-auto">  -->
  
</div>

        </div>
      </div>

    </div>
  </div>
</section>

<?php
// Database connection settings
$servername = "localhost"; // Replace with your server name
$username = "root";        // Replace with your database username
$password = "";            // Replace with your database password
$dbname = "restaurants";   // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch chefs from the database
$sql = "SELECT chef_name, chef_position, chef_description, chef_image FROM chiefs";
$result = $conn->query($sql);
?>

<!-- Chefs Section -->
<section id="chefs" class="py-16 bg-gray-100">

  <!-- Section Title -->
  <div class="container mx-auto text-center mb-4 py-4" data-aos="fade-up">
      <h2 class="font-heading text-3xl md:text-4xl font-bold text-gray-800">Chefs</h2>
      <p class="font-body text-lg text-gray-600 mt-2">
          <span>Our</span> 
          <span class="text-red-500">Professional Chefs</span>
      </p>
  </div>

  <!-- Chefs Grid -->
  <div class="container mx-auto">
    <div class="grid lg:grid-cols-3 gap-8">

      <?php if ($result->num_rows > 0): ?>
          <?php while ($chef = $result->fetch_assoc()): ?>
              <!-- Chef Member -->
              <div class="mx-4 bg-gradient-to-r from-yellow-500 to-orange-500 shadow-md rounded-lg overflow-hidden" data-aos="fade-up" data-aos-delay="100">
                <div class="relative">
                  <img src="../Resturantadmin/process/images-store/<?= htmlspecialchars($chef['chef_image']); ?>" alt="<?= htmlspecialchars($chef['chef_name']); ?>" class="w-full h-72 object-cover">
                  <div class="absolute inset-0 flex items-center justify-center opacity-0 hover:opacity-100 bg-black bg-opacity-50 transition-opacity duration-300">
                    <div class="flex space-x-4">
                      <a href="#" class="text-white hover:text-red-500"><i class="bi bi-twitter"></i></a>
                      <a href="#" class="text-white hover:text-red-500"><i class="bi bi-facebook"></i></a>
                      <a href="#" class="text-white hover:text-red-500"><i class="bi bi-instagram"></i></a>
                      <a href="#" class="text-white hover:text-red-500"><i class="bi bi-linkedin"></i></a>
                    </div>
                  </div>
                </div>
                <div class="p-6 text-center">
                  <h2 class="text-xl font-bold text-gray-800"><?= htmlspecialchars($chef['chef_name']); ?></h2>
                  <span class="text-brown-500 text-lg"><?= htmlspecialchars($chef['chef_position']); ?></span>
                  <p class="text-white mt-4">
                    <?= htmlspecialchars($chef['chef_description']); ?>
                  </p>
                </div>
              </div>
          <?php endwhile; ?>
      <?php else: ?>
          <p class="text-center text-gray-600">No chefs found.</p>
      <?php endif; ?>

    </div>
  </div>

</section>

<?php
// Close the database connection
$conn->close();
?>



<section class="about-us bg-gray-200 text-black py-16">
    <div class="container mx-auto px-6">
        <!-- <div class="text-center ">
            <h1 class="text-4xl font-bold mb-6">About Us</h1>
            <p class="text-lg max-w-2xl mx-auto">
               
            </p>
        </div> -->
        
        <!-- <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mt-12 ">
            <div class="history p-8 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg shadow-lg">
                <h2 class="text-2xl font-semibold mb-4">Our History</h2>
                <p class="text-white">
                   
                </p>
            </div>

            <div class="mission p-8 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg shadow-lg">
                <h2 class="text-2xl font-semibold mb-4">Our Mission & Vision</h2>
                <p class="text-white">
                    
                </p>
            </div>
        </div> -->

        <div class="team mt-12">
        <h2 class="font-heading text-center text-3xl md:text-4xl font-semibold mb-6">Meet Our Team</h2>
            <div class="flex flex-wrap justify-center gap-8 ">
                <div class="team-member bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-6 rounded-lg shadow-lg w-64">
                    <img src="../images/kpic2.JPG" alt="Chef John" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-center">Kashif Qamar</h3>
                    <p class=" text-center">Head Chef</p>
                </div>

                <div class="team-member bg-gradient-to-r from-yellow-500 to-orange-500 text-white p-6 rounded-lg shadow-lg w-64">
                    <img src="../images/fahad.jpg" alt="Manager Jane" class="w-32 h-32 rounded-full mx-auto mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-center">Shah Fahad</h3>
                    <p class=" text-center">Restaurant Manager</p>
                </div>
            </div>
        </div>
    </div>
</section>


<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.0.min.js"></script>
    <script type="text/javascript" src="https://code.jquery.com/jquery-migrate-1.2.1.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="../js/app.js"></script>

</body>
<footer class="bg-gray-900 text-white py-16">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h3 class="text-xl font-semibold mb-4 border-b-2 border-yellow-500 inline-block">About Us</h3>

            <p class="text-gray-400 mb-4">It was popularised in the 1960s with the release of latest sheets containing Lorem Ipsum passage.</p>
            <button class="bg-yellow-500 text-gray-900 px-4 py-2 rounded-lg"><a href="./pages/aboutuspage.php">Read More</a> </button>
        </div>

        <div>
            <h3 class="text-xl font-semibold mb-4 border-b-2 border-yellow-500 inline-block">Quick Links</h3>
            <ul class="space-y-2 text-gray-400">
                <li><a href="#" class="hover:text-white">Home</a></li>
                <li><a href="#" class="hover:text-white">About Us</a></li>
                <li><a href="#" class="hover:text-white">Products</a></li>
                <li><a href="#" class="hover:text-white">Blog</a></li>
                <li><a href="#" class="hover:text-white">Services</a></li>
                <li><a href="#" class="hover:text-white">Gallery</a></li>
                <li><a href="#" class="hover:text-white">Contact Us</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-xl font-semibold mb-4 border-b-2 border-yellow-500 inline-block">Follow Us</h3>
            <ul class="space-y-4">
                <li class="flex items-center">
                    <img src="../icons/facebook.svg" alt="Facebook" class="w-6 h-6 mr-2">
                    <a href="https://www.facebook.com/codersgyan" class="text-gray-400 hover:text-white">Facebook</a>
                </li>
                <li class="flex items-center">
                    <img src="../icons/twitter.svg" alt="Twitter" class="w-6 h-6 mr-2">
                    <a href="https://twitter.com/CoderGyan" class="text-gray-400 hover:text-white">Twitter</a>
                </li>
                <li class="flex items-center">
                    <img src="../icons/google.svg" alt="Google" class="w-6 h-6 mr-2">
                    <a href="#" class="text-gray-400 hover:text-white">Google +</a>
                </li>
                <li class="flex items-center">
                    <img src="../icons/instagram.svg" alt="Instagram" class="w-6 h-6 mr-2">
                    <a href="https://www.instagram.com/codersgyan/" class="text-gray-400 hover:text-white">Instagram</a>
                </li>
            </ul>
        </div>

        <div>
            <h3 class="text-xl font-semibold mb-4 border-b-2 border-yellow-500 inline-block">Instagram</h3>
            <div class="grid grid-cols-3 gap-2">
                <img src="../images/food-table.jpg" alt="Instagram Image 1" class="w-full h-20 object-cover">
                <img src="../images/food-table.jpg" alt="Instagram Image 2" class="w-full h-20 object-cover">
                <img src="../images/food-table.jpg" alt="Instagram Image 3" class="w-full h-20 object-cover">
                <img src="../images/food-table.jpg" alt="Instagram Image 4" class="w-full h-20 object-cover">
                <img src="../images/food-table.jpg" alt="Instagram Image 5" class="w-full h-20 object-cover">
                <img src="../images/food-table.jpg" alt="Instagram Image 6" class="w-full h-20 object-cover">
            </div>
        </div>
    </div>
</footer>

<footer class="bg-gray-800 text-gray-400 py-4">
    <div class="container mx-auto px-4 text-center">
        <p>Copyright © 2020. All rights reserved by 
            <a href="https://www.instagram.com/codersgyan/" class="text-yellow-500 hover:text-yellow-400">K Qamar's </a>.
        </p>
    </div>
</footer>

</html>