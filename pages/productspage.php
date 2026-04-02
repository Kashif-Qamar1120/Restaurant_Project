<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

?>

<!DOCTYPE html>
<html lang="en">
<head></head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <script src="https://cdn.tailwindcss.com"></script>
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

<!-- Menu Section -->
<section id="menu" class="menu section py-16 bg-gray-50">

  <!-- Section Title -->
  <div class="container mx-auto text-center mb-12" data-aos="fade-up">
    <h2 class="text-4xl font-bold mb-2">Menu</h2>
    <div class="text-lg text-gray-700"><span>Check Our Tasty</span> <span class="font-semibold text-red-600">Menu</span></div>
  </div>
  <!-- End Section Title -->

  <div class="container mx-auto" data-default-filter="*" data-layout="masonry" data-sort="original-order">
    
    <!-- Menu Container -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 m-8" data-aos="fade-up" data-aos-delay="200">

      <?php
        $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");
        // Fetching products
        $sql = "SELECT * FROM add_product JOIN p_category ON add_product.p_category = p_category.C_id";
        $result = mysqli_query($con, $sql) or die("Query unsuccessful");

        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            // Display each product as a card
            echo '
            <div class="menu-item filter-starters flex space-x-4">
              <img src="../Resturantadmin/images-store/' . $row['p_image'] . '" class="menu-img w-24 h-24 object-cover rounded-lg shadow-md" alt="' . $row['p_name'] . '">
              <div>
                <div class="menu-content flex justify-between items-center">
                  <a href="#" class="text-xl font-bold">' . $row['p_name'] . '</a><span class="text-lg font-semibold text-red-600">$' . number_format($row['p_price'], 2) . '</span>
                </div>
                <div class="menu-ingredients text-gray-600">' . $row['p_description'] . '</div>
              </div>
            </div>';
          }
        } else {
          echo "<p class='text-center text-gray-600'>No menu items found.</p>";
        }
      ?>

    </div>
    <!-- End Menu Container -->

  </div>

</section>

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