<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed: " . mysqli_connect_error());

if (isset($_POST['user']) && $_POST['user'] == 'signin') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = "SELECT * FROM signup WHERE signup_email='$email' AND signup_password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result); 
        $_SESSION['signup_name'] = $row['signup_name']; 

        header("Location: ../index.php");
        exit();
    } else {
        $error_message = "Invalid email or password!";
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>singIn</title>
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
                            <a href="./SignUP.php">  <button class="mr-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-white text-xs rounded-md shadow-lg hover:from-yellow-500 hover:to-orange-600 transition duration-200  border-4 border-white w-14 h-8 mt-6 font-semibold">
                                Sign Up
                              </button></a>
                              <?php endif; ?>
                    </div>
                    </div>

                </div>

                </div>
            

</nav>


<body class="font-sans">

    <section class="signin flex justify-center" style="margin-top: 40px; margin-bottom:40px;">
        <div class="main-container bg-white shadow-xl rounded-md w-[380px] lg:w-[70%] md:w-[90%] sm-[40%]">
            <div
                class="header bg-gradient-to-r from-yellow-500 to-orange-500 flex items-center rounded-t-md px-5  w-[100%] h-[50px] shadow-[1px_1px_7px_0px] shadow-[#f8f8f8] ">
                <h2 class=" py-3 font-bold text-[px] width-100 ">Connect to your Account</h2>
            </div>
            <div class=" flex justify-center ">
                <div
                    class="welcomemsg-container flex items-center w-[50%] pt-7 pb-5 rounded-bl-md bg-[url('../images/bg-img002.jpeg')] bg-cover bg-center no-repeat hidden md:flex ">
                    <h2 class="message px-12 text-white text-[40px] font-bold ">
                        Welcome Back!</h2>
                </div>
                <div
                    class="form-container-container px-12 pt-2 rounded-r-md py-3 bg-[#ffffff] w-full lg:w-[50%] md:w-[50%] ">




                    <?php if (isset($error_message)): ?>
            <p class="text-center text-red-600 mb-4"><?php echo $error_message; ?></p>
        <?php endif; ?>



                    <form action="" method="POST">
                    <input type="hidden" name="user" value="signin">
                        <h2 class="text-md font-semibold text-center">By Email</h2>
                        <input
                            class="py-3 px-6 h-[42px] mt-2 w-[100%] rounded-md border-gray-300 border text-sm focus:outline-none placeholder-gray-500 bg-[#f8f8f8]"
                            type="email" name="email" placeholder="Email" required>
                        <input
                            class="py-3 px-6 h-[42px] mt-4 w-[100%] rounded-md bg-gray-50 border-gray-300 border text-sm focus:outline-none placeholder-gray-500 bg-[#f8f8f8]"
                            type="password" name="password" placeholder="Password" required>
                        <div class="flex justify-between ">
                            <div class="remember-me flex items-center gap-1">
                                <input type="checkbox" id="remember-me" name="remember-me" checked>
                                <label class="text-[11px] text-gray-600  " for="remember-me">Remember me</label>
                            </div>
                            <div class="forgot-password ">
                                <a class="underline underline-offset-1 hover:no-underline text-gray-600 text-[11px]"
                                    href="./reset.html">Forgot your password?</a>
                            </div>
                        </div>
                        <div class="login-btn mt-5">
                            <button
                                class="btn text-md font-bold h-[41px] bg-gradient-to-r from-yellow-500 to-orange-500 w-[100%] rounded-md hover:bg-yellow-500 hover:scale-105 transition-all duration-[.3s] ease-linear">Login</button>
                        </div>
                    </form>
                    <div class="flex items-center justify-between mt-3">
                        <hr class="w-1/3 border-gray-300">
                        <span class="text-gray-500">OR</span>
                        <hr class="w-1/3 border-gray-300">
                    </div>
                    <div class="social-login mt-4">
                        <button
                            class="flex justify-between items-center font-bold mt-2 bg-[#3b5998;] w-[100%] py-3 h-[42px] rounded-md px-5 text-white text-sm hover:scale-105 transition-all duration-[.3s] ease-linear">
                            <div>Login with fackbook</div>
                            <div class="w-9 h-8 border-gray-400 border-l-2">
                                <img class="ml-1 border-gray-400" src="../icons/facebook-logo.svg" width="32spx"
                                    alt="facebook logo">
                            </div>
                        </button>
                        <button
                            class="flex justify-between items-center font-bold mt-3 bg-[#dd4b39] w-[100%] h-[42px] py-3  rounded-md px-4 text-white text-sm hover:scale-105  transition-all  duration-[.3s] ease-linear">
                            <div class="">Login with Google</div>
                            <div class="w-10 h-8 border-gray-400 border-l-2" style="margin-left: 10px;">
                                <img class="ml-3 border-gray-400 " src="../icons/google-plus.svg" width="29px"
                                    alt="google logo">
                            </div>
                        </button>
                    </div>
                    <p class="text-[10px] text-center mt-2 text-gray-400 leading-3 ">Don't worry, we won't post anything
                        to your social
                        accounts without your permission.</p>
                    <div class="signup mt-3 ">
                        <p class="text-[13px] text-gray-600 text-center ">Don't have an account yet? <a
                                class="underline underline-offset-1 hover:no-underline" href="../pages/SignUP.php">Click here
                                to signup</a></p>
                    </div>
                    <div class="list mt-3 w-100">
                        <ul class="flex gap-5 justify-center ">
                            <li><a class="underline underline-offset-1 hover:no-underline text-sm"
                                    href="contact.html">Contact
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

  <script>
    const toggleBtn = document.querySelector('.toggle-btn');
const menu = document.querySelector('.dropdown-menu');
const overlay = document.getElementById('full-screen');

toggleBtn.addEventListener('click', () => {

menu.classList.toggle('left-0'); 
menu.classList.toggle('left-[-100%]');

overlay.classList.toggle('hidden');
document.body.classList.toggle('no-scroll');
});

</script>
<script src="./index.js"></script>

  
</body>

</html>


