<section class="top-products bg-[#F0F0F0] py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 mb-2">Category</h1>
        <div class="flex justify-center mt-[-25px]"><img src="./icons/hr.svg" alt=""></div>
        <div class="relative overflow-hidden mt-6">
            <div class="flex justify-around overflow-x-auto p-4" id="slider-container">

                <?php
                $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

                // Fetch categories from the database
                $sql = "SELECT * FROM add_product 
                        JOIN p_category ON add_product.p_category = p_category.C_id";
                $result = mysqli_query($con, $sql) or die("Query unsuccessful");

                $displayedCategories = []; // Array to store displayed category IDs
                $count = 0; // Counter to limit the number of displayed categories

                if (mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        // Check if the category has already been displayed
                        if (!in_array($row['C_id'], $displayedCategories)) {
                            $displayedCategories[] = $row['C_id']; // Add category ID to the array
                            $count++; // Increment the counter

                            // Stop the loop after displaying 4 unique categories
                            if ($count > 4) {
                                break;
                            }
                ?>

                <!-- Dynamic Category Card -->
                <div class="category-card bg-gradient-to-r from-yellow-500 to-orange-500 p-6 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 w-64 h-80 flex flex-col justify-between" style="box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);">
                    <div class="product-image flex items-center justify-center mb-4">
                        <img src="./Resturantadmin/images-store/<?php echo $row['p_image']; ?>" alt="Category Icon" class="w-24 h-24 object-cover rounded-full border-4 border-white shadow-lg">
                    </div>
                    <div class="text-center flex-grow">
                        <h3 class="text-2xl font-semibold text-white"><?php echo $row['C_name']; ?></h3>
                        <p class="text-gray-600 mb-4 text-white"><?php echo $row['p_description']; ?></p>
                    </div>
                    <!-- <a href="#" class="bg-white text-yellow-500 font-bold px-4 py-2 rounded-full hover:bg-gray-100 hover:text-yellow-600 transition-colors duration-300 shadow-md text-center">
                        View <?php echo $row['C_name']; ?>
                    </a> -->
                </div>

                <?php
                        } 
                    } 
                } else {
                    echo "<p class='text-center text-gray-500'>No categories available.</p>";
                }

                mysqli_close($con);
                ?>
            </div>
        </div>

        <div class="text-center mt-8">
            <button class="btn btn-secondary bg-gray-800 text-white px-6 py-3 rounded-lg transition duration-300 ease-in-out transform hover:bg-yellow-500 hover:text-gray-800 hover:scale-105 shadow-md hover:shadow-lg">
                <a href="./pages/category.php">View More</a>
            </button>
        </div>
    </div>
</section>
