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
    <title>Blogs</title>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <script src="https://cdn.tailwindcss.com"></script>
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
<section class="text-center py-16">
        <!-- Title -->
        <h1 class="font-heading text-4xl md:text-5xl font-bold text-gray-800 mb-4">
            Our Blog & Articles
        </h1>
        <!-- Description -->
        <p class="font-body text-lg text-gray-500 max-w-2xl mx-auto">
            We consider all the drivers of change gives you the components you need to change to create a truly happens.
        </p>
    </section>


  <main class="container mx-auto my-10">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 m-4">
            
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-1.jpg" alt="Blog 1" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">5 Signature Dishes You Must Try</h2>
                    <p class="text-gray-600 mt-4">Discover our top dishes that keep our customers coming back for more. From classic favorites to modern delights, there’s something for everyone!</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-2.jpg" alt="Blog 2" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">Behind the Scenes: A Day in Our Kitchen</h2>
                    <p class="text-gray-600 mt-4">Ever wonder what it’s like inside a busy restaurant kitchen? Join us for a behind-the-scenes look at how our chefs prepare your favorite meals.</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-3.jpg" alt="Blog 3" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">The Perfect Wine Pairing for Every Meal</h2>
                    <p class="text-gray-600 mt-4">Pairing wine with food is an art! Learn how to choose the perfect wine for different dishes on our menu, and elevate your dining experience.</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-4.jpg" alt="Blog 4" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">Seasonal Menu Updates: What’s New?</h2>
                    <p class="text-gray-600 mt-4">We’re always updating our menu with fresh, seasonal ingredients. Check out what’s new this season and plan your next meal with us!</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-slider-3.jpg" alt="Blog 5" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">How to Make Our Famous Dessert at Home</h2>
                    <p class="text-gray-600 mt-4">Can’t get enough of our desserts? We’re sharing the recipe for one of our best-selling desserts so you can recreate it in your own kitchen!</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <img src="../images/events-slider-1.jpg" alt="Blog 6" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h2 class="text-2xl font-bold">Our Journey: From Small Eatery to Top Restaurant</h2>
                    <p class="text-gray-600 mt-4">Read about our humble beginnings and how we grew into one of the most loved restaurants in the city. It’s been an exciting journey!</p>
                    <a href="#" class="mt-4 inline-block text-red-600 hover:underline">Read More</a>
                </div>
            </div>

        </div>
    </main>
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