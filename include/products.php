<!-- ############top products#### -->
<section class="top-products bg-[#F0F0F0] py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold text-center mb-8 mb-2">Top Products</h1>
        <div class="flex justify-center mt-[-25px]"><img src="./icons/hr.svg" alt=""></div>

        <div class="splide mt-6 ml-12" id="product-slider">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php
                    $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");
                    
                    // Fetch only 6 products from the database
                    $sql = "SELECT * FROM add_product JOIN p_category ON add_product.p_category = p_category.C_id ";
                    $result = mysqli_query($con, $sql) or die("Query unsuccessful");
                    
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <li class="splide__slide">
                            <div class="food-card bg-white p-6 rounded-lg shadow-lg w-72 h-[440px] hover:shadow-2xl transition-all duration-300 transform hover:scale-105">
                            <div class="product-image flex items-center justify-center mb-4">
    <img src="./Resturantadmin/images-store/<?php echo $row['p_image']; ?>" alt="<?php echo $row['p_name']; ?>" class="w-40 h-40 object-cover rounded-full border-4 border-yellow-500 shadow-md">
</div>

                                
                                <hr class="my-4">
                                <h2 class="text-center text-2xl font-semibold text-gray-800"><?php echo $row['p_name']; ?></h2>
                                <p class="text-center text-gray-600 mt-2 mb-4"><?php echo $row['p_description']; ?></p>
                                <div class="stars flex justify-center items-center my-2">
                                    <img src="./icons/start-filled.svg" alt="" class="h-4">
                                    <img src="./icons/start-filled.svg" alt="" class="h-4">
                                    <img src="./icons/start-filled.svg" alt="" class="h-4">
                                    <img src="./icons/star-grey.svg" alt="" class="h-4">
                                    <img src="./icons/star-grey.svg" alt="" class="h-4">
                                </div>
                                <div class="flex justify-between items-center mb-4">
                                    <div class="price text-lg font-bold text-gray-800">$<?php echo $row['p_price']; ?></div>
                                    <div class="text-sm text-green-500 font-medium">Available</div>
                                </div>
                            </div>
                        </li>
                    <?php
                        }
                    } else {
                        echo "<li class='splide__slide'><div class='text-center text-gray-500'>No products available.</div></li>";
                    }
                    mysqli_close($con); 
                    ?>
                </ul>
            </div>
        </div>

        <div class="text-center mt-8">
            <button class="btn btn-secondary bg-gradient-to-r from-yellow-500 to-orange-500 text-white px-6 py-3 rounded-lg transition duration-300 ease-in-out transform hover:bg-gray-800 hover:text-gray-800 hover:scale-105 shadow-md hover:shadow-lg">
                <a href="./pages/productspage.php">View More</a>
            </button>
        </div>
    </div>
</section>
<!-- Add Splide JS -->
<script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/js/splide.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        new Splide('#product-slider', {
            type   : 'loop',
            perPage: 3,
            perMove: 3,
            autoplay: true,
            interval: 2000,  // Auto-move every 2 seconds
            pauseOnHover: true,
            pagination: false,
            arrows: false,
        }).mount();
    });
</script>
