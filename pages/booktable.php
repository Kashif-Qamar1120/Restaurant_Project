<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Book A Table</title>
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
    
          

<body>

<!-- Book A Table Section -->
<section id="book-a-table" class="py-16 bg-gray-100">
  <!-- Section Title -->
  <div class="container mx-auto text-center mb-8">
    <h2 class="text-3xl font-bold">Book A Table</h2>
    <p class="text-xl mt-2">
      <span>Book Your</span>
      <span class="text-red-500">Stay With Us</span>
    </p>
  </div>

  <!-- Container for image and form -->
  <div class="container mx-auto">
    <div class="grid lg:grid-cols-2 gap-8">

      <!-- Image Section -->
      <div class="h-full">
        <img src="../images/reservation.jpg" alt="Reservation" class="object-cover ml-4 w-full h-[520px] rounded-md">
      </div>

      <!-- Form Section -->
      <div class="bg-white p-8 rounded-md shadow-lg flex items-center">
        <form action="" method="post" class="w-full space-y-6">

          <!-- Form Inputs -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <input type="text" name="name" placeholder="Your Name" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
            <input type="email" name="email" placeholder="Your Email" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
            <input type="text" name="phone" placeholder="Your Phone" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
            <input type="date" name="date" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
            <input type="time" name="time" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
            <input type="number" name="people" placeholder="# of people" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300" required>
          </div>

          <!-- Message Box -->
          <textarea name="message" rows="4" placeholder="Message" class="w-full p-3 border rounded-md focus:outline-none focus:ring focus:ring-red-300"></textarea>

          <!-- Submit Button -->
          <div class="text-center">
            <button type="submit" class="bg-gradient-to-r from-yellow-500 to-orange-500 text-white py-3 px-8 rounded-md hover:bg-red-600 focus:outline-none focus:ring focus:ring-red-300">
              Book a Table
            </button>
          </div>

        </form>
      </div>

    </div>
  </div>
</section>


</body>

<footer class="bg-gray-900 text-white py-16">
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div>
            <h3 class="text-xl font-semibold mb-4 border-b-2 border-yellow-500 inline-block">About Us</h3>

            <p class="text-gray-400 mb-4">It was popularised in the 1960s with the release of latest sheets containing Lorem Ipsum passage.</p>
            <button class="bg-yellow-500 text-gray-900 px-4 py-2 rounded-lg"> <a href="../pages/aboutuspage.php">Read More</a></button>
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


<!-- #############Book Table POST####################### -->

<?php 

// Check if the form has been submitted and required fields are present
if (isset($_POST['name']) && isset($_POST['email']) && isset($_POST['phone']) && isset($_POST['date']) && isset($_POST['time']) && isset($_POST['people']) && isset($_POST['message'])) {
    
    // Retrieve form data
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $people = $_POST['people'];
    $message = $_POST['message'];

    // Database connection
    $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

    // SQL query to insert the data into the book_table table
    $sql = "INSERT INTO book_table (T_name, T_email, T_phone, T_date, T_time, T_people, T_message) VALUES ('{$name}', '{$email}', '{$phone}', '{$date}', '{$time}', '{$people}', '{$message}')";
    $result = mysqli_query($con, $sql) or die("Query unsuccessful");

    // Close the connection
    mysqli_close($con);
    
    
    echo "<script>alert('Table Booked Successfully!'); window.location.href='booktable.php';</script>";
}

?>
