<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <link rel="stylesheet" href="./signup.html">
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./output.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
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
                            <a href="./SignIN.php">  <button class="mr-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs rounded-md shadow-lg hover:from-yellow-500 hover:to-orange-600 transition duration-200  border-4 border-white w-14 h-8 mt-6 font-semibold">
                                Sign In
                              </button></a>
                              <?php endif; ?>
                    </div>
                    </div>

                </div>

                </div>
            

</nav>
       


<body class="font-sans">
    <section class="signin flex justify-center mt-3 " style="margin-top: 40px; margin-bottom:40px;">
        <div class=" bg-white  shadow-xl rounded-md w-[350px] lg:w-[70%] md:w-[90%] sm-[70%] ">
            <div
                class="bg-gradient-to-r from-yellow-500 to-orange-500 rounded-t-md flex items-center px-5 h-[50px] shadow-[1px_1px_7px_0px] shadow-[#f8f8f8] ">
                <h2 class="py-3 text-[12px] md:text-sm lg:text-[16px]"><span class="font-bold">Connect with Your Account
                    </span>and start enjoying a whole slew of
                    perks!</h2>
            </div>
            <div class="flex justify-center  ">
                <div
                    class="msg-container w-[50%] bg-cover flex items-center rounded-b-md bg-[url('../images/bg-img002.jpeg')] bg-center no-repeat hidden md:flex">
                    <h2 class="message px-12 text-white text-[40px] font-bold ">
                        Join
                        With Us
                    </h2>
                </div>
               
                <div
                    class="form-container px-12 pt-3 py-4 bg-[#ffffff] rounded-r-md w-[50%] w-full lg:w-[50%] md:w-[50%]">
                    <?php
        if (isset($_SESSION['message'])) {
            echo '<p class="text-center text-red-600">' . $_SESSION['message'] . '</p>';
        }
        ?>
                    <form action="../Resturantadmin/process/signupPro.php" method = "post">
                        <input type="hidden"  name="user" value="signup">

                        <h3 class="text-md font-[700] text-center ">Sign up By email</h3>
                    <input
                        class="py-3 px-6 h-[42px] mt-2 w-[100%] rounded-md focus:outline-none border-gray-300 border text-sm laceholder-gray-500 bg-[#f8f8f8]"
                        type="text" name="name" placeholder="Name" required>
                    <input
                        class="py-3 px-6 h-[42px] mt-2 w-[100%] rounded-md focus:outline-none border-gray-300 border text-sm laceholder-gray-500 bg-[#f8f8f8]"
                        type="email" name="email" placeholder="Email" required>
                    <input
                        class="py-3 px-6 h-[42px] mt-2 w-[100%] rounded-md focus:outline-none border-gray-300 border text-sm laceholder-gray-500 bg-[#f8f8f8]"
                        type="password" name="password" placeholder="Password" required>
                        <div class="login-btn mt-4">
                            <button type ="submit"
                                class="btn font-bold h-[41px] bg-gradient-to-r from-yellow-500 to-orange-500 w-[100%] rounded-md hover:bg-yellow-500 hover:scale-105  transition-all duration-[.3s] ease-linear">Sign
                                up</button>
                        </div>
                        <p class="text-[10px] mt-2 text-gray-600 leading-3 text-center">By signing up, I accept the <a
                                class="underline underline-offset-1 hover:no-underline" href="#"> terms of use
                                agreement.</a> An email will be sent to confirm my account.</p>
                    </form>
                    <div class="lines flex justify-between mt-5 ">
                        <hr class="w-40 border-1 border-gray-300 mt-3">
                        <span class="text-gray-500">OR</span>
                        <hr class="w-40 border-1 border-gray-300 mt-3">
                    </div>


                    <div class="social-signup mt-3">
                        <h2 class="text-[14px] font-[700] text-center">Sign up with your social media account</h2>
                        <button
                            class="flex justify-between items-center font-bold mt-5 bg-[#3b5998;] w-[100%] py-3  h-[42px]  rounded-md px-5 text-white text-sm hover:scale-105 transition-all duration-[.3s] ease-linear">
                            <div class="">Sign up with fackbook</div>
                            <div class="w-9 h-8 border-gray-400 border-l-2">
                                <img class="ml-1 border-gray-400" src="../icons/facebook-logo.svg" width="32px" alt="">
                            </div>
                        </button>
                        <button
                            class="flex justify-between items-center font-bold mt-3 bg-[#dd4b39] w-[100%] h-[42px] py-3 rounded-md px-4 text-white text-sm hover:scale-105 transition-all duration-[.3s] ease-linear">
                            <div class="">Sign up with Google</div>
                            <div class="w-10 h-8 border-gray-400 border-l-2">
                                <img class="ml-3 border-gray-400 " src="../icons/google-plus.svg" width="28px"
                                    alt="google logo">
                            </div>
                        </button>
                    </div>
                    <p class="text-[10px] mt-2 text-gray-500 leading-3 text-center"><em> Don't worry, we won't
                            postanything to your social accounts without your permission. </em></p>
                    <div class="signup mt-5 text-md">
                        <p class="text-[13px] text-blue-700 text-center">Already have an account? <a
                                class="underline underline-offset-1 hover:no-underline " href="../pages/SignIN.php">sign in</a>
                        </p>
                    </div>
                    <div class="list mt-3 w-100">
                        <ul class="flex  gap-5 justify-center  ">
                            <li><a class="underline underline-offset-1 hover:no-underline text-sm"
                                    href="../pages/Contactpage.php">Contact
                                    us</a></li>
                            <li><a class="underline underline-offset-1 hover:no-underline text-sm " href="#">Privacy
                                    policy</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

  <!-- #############################javascript#######################3 -->

</body>

</html>



