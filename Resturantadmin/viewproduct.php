<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Product Form and Display</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Core CSS -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- MetisMenu CSS -->
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <!-- Timeline CSS -->
    <link href="dist/css/timeline.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <!-- Morris Charts CSS -->
    <link href="bower_components/morrisjs/morris.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
  
</head>

<body class="bg-gray-100">

<div id="wrapper" class="flex">
    <?php include ('includes/leftpanel.php'); ?>
    
    <!-- Page Wrapper -->
    <div id="page-wrapper" class="flex-1 p-6">
        <div class="row">
            <div class="col-lg-12 my-4">
                <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg ">
                    My Restaurant View Products
                </h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <?php
                $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");
                
                // Delete functionality
                if (isset($_GET['delete'])) {
                    $id_to_delete = $_GET['delete'];
                    $delete_query = "DELETE FROM add_product WHERE p_id = $id_to_delete";
                    mysqli_query($con, $delete_query) or die("Delete query unsuccessful");
                    
                }

                // Fetching products
                $sql = "SELECT * FROM add_product JOIN p_category WHERE add_product.p_category = p_category.C_id";
                $result = mysqli_query($con, $sql) or die("Query unsuccessful");

                if (mysqli_num_rows($result) > 0) {
                ?>
                <div class="p-8 bg-gradient-to-br from-purple-400 via-pink-500 to-red-500 text-white rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold mb-6">Product Details</h2>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow-lg text-gray-800">
                            <thead>
                                <tr class="bg-gray-200 text-left">
                                    <th class="py-3 px-6 font-semibold">S_no</th> <!-- Serial Number -->
                                    <th class="py-3 px-6 font-semibold">Name</th>
                                    <th class="py-3 px-6 font-semibold">Price</th>
                                    <th class="py-3 px-6 font-semibold">Description</th>
                                    <th class="py-3 px-6 font-semibold">Category</th>
                                    <th class="py-3 px-6 font-semibold">Image</th>
                                    <th class="py-3 px-6 font-semibold">Actions</th> <!-- Actions Column -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $serial_no = 1; // Initialize serial number
                                while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-100 transition-colors">
                                        <td class="py-3 px-6"><?php echo $serial_no++; ?></td> <!-- Display Serial Number -->
                                        <td class="py-3 px-6"><?php echo $row['p_name']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['p_price']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['p_description']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['C_name']; ?></td>
                                        <td class="py-3 px-6">
                                            <img src="./images-store/<?php echo $row['p_image']; ?>" alt="<?php echo $row['p_name']; ?>" class="w-16 h-16 object-cover rounded-md">
                                        </td>
                                        <td class='border px-4 py-2'>
                                                    <!-- <a href='viewproduct.php?edit=<?php echo $row['p_id']; ?>' class='bg-yellow-400 hover:bg-yellow-500 text-white py-1 px-2 rounded mr-2'>Edit</a> -->
                                                    <a href='viewproduct.php?delete=<?php echo $row['p_id']; ?>' class='bg-red-500 hover:bg-red-600 text-white py-1 px-4 rounded' onclick='return confirm("Are you sure you want to delete this category?")'>Delete</a>
                                                </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                } else {
                    echo "<h1>Record Not Found</h1>";
                }
                mysqli_close($con);
                ?>
            </div>
        </div>

        <script>
            function previewImage(event) {
                const file = event.target.files[0];
                const preview = document.getElementById('image-preview');
                const placeholder = document.getElementById('image-placeholder');

                if (file) {
                    const reader = new FileReader();

                    reader.onload = function(e) {
                        preview.src = e.target.result; // Set the src of the image preview
                        preview.style.display = 'block'; // Show the image
                        placeholder.style.display = 'none'; // Hide the placeholder text
                    };

                    reader.readAsDataURL(file); // Read the file as a data URL
                } else {
                    // If no file is selected, reset the preview
                    preview.src = '';
                    preview.style.display = 'none';
                    placeholder.style.display = 'block';
                }
            }
        </script>
    </div>
</div>
</body>
</html>
