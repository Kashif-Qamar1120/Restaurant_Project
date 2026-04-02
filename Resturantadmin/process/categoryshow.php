<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Form and Display</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Core CSS -->
    <link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="../bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body class="bg-gray-100">

<div id="wrapper" class="flex">
    <nav>
        <div class="navbar-default sidebar" role="navigation" style="background: linear-gradient(135deg, #667eea, #764ba2); height: 100%; margin:0px; padding: 20px;">
            <div class="sidebar-nav navbar-collapse">
                <ul class="nav" id="side-menu" style="list-style-type: none; padding-left: 0;">
                    <li class="flex justify-center mb-6">
                        <img src="../images/k-logo-removebg-preview.png" alt="Logo" style="height: 95px; width: 140px;">
                    </li>
                    <li class="sidebar-search mb-6">
                        <div class="input-group custom-search-form" style="display: flex; align-items: center;">
                            <input type="text" class="form-control" placeholder="Search..." style="flex: 1; padding: 10px; border-radius: 5px 0 0 5px; border: 1px solid #ddd;">
                            <span class="input-group-btn">
                                <button class="btn btn-default" type="button" style="padding: 10px; background-color: #fff; border: 1px solid #ddd; border-radius: 0 5px 5px 0;">
                                    <i class="fa fa-search" style="color: #764ba2;"></i>
                                </button>
                            </span>
                        </div>
                    </li>

                    <li><a href="../index.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-dashboard fa-fw" style="margin-right: 10px;"></i> Dashboard</a></li>
                    <li><a href="../addproduct.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> Add Product</a></li>
                    <li><a href="../viewproduct.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> View Product List</a></li>
                    <li><a href="../booktable.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> View Table Booking</a></li>
                    <li><a href="../category.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> Add Category</a></li>
                    <li><a href="../login.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> View Logins</a></li>
                    <li><a href="../blogs.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> Add Blogs</a></li>
                    <li><a href="../chefs.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"></a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div id="page-wrapper" class="flex-1 p-6">
        <div class="row">
            <div class="col-lg-12 my-4">
                <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg">
                    My Restaurant Show Categories
                </h1>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="container mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-1 mx-28 my-8">
                        <div class="p-8 bg-white rounded-lg shadow-lg">
                            <?php
                            $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

                            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                                $category_name = $_POST['product_category'];
                                $category_description = $_POST['category_description'];
                                $category_image = $_FILES['category_image']['name']; // New field for image
                                $target_dir = "../uploads/";
                                $target_file = $target_dir . basename($category_image);

                                if (move_uploaded_file($_FILES['category_image']['tmp_name'], $target_file)) {
                                    $sql = "INSERT INTO p_category (C_name, C_description, C_image) VALUES ('{$category_name}', '{$category_description}', '{$category_image}')";
                                    mysqli_query($con, $sql) or die("Query unsuccessful");
                                    echo "<script>alert('Category Added Successfully!'); window.location.href='categoryshow.php';</script>";
                                } else {
                                    echo "<script>alert('Error uploading file.');</script>";
                                }
                            }
                            ?>

                        </div>

                        <div class="mt-8">
                            <h2 class="text-2xl font-bold mb-6">Manage Categories</h2>

                            <table class="table-auto w-full bg-white rounded-lg shadow-lg">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-2">C_no</th>
                                        <th class="px-4 py-2">Category Name</th>
                                        <th class="px-4 py-2">Description</th>
                                        <th class="px-4 py-2">Image</th> <!-- New column for Image -->
                                        <th class="px-4 py-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql = "SELECT * FROM p_category";
                                    $result = mysqli_query($con, $sql) or die("Query unsuccessful");

                                    if (mysqli_num_rows($result) > 0) {
                                        $counter = 1;
                                        while ($row = mysqli_fetch_assoc($result)) { ?>
                                            <tr>
                                                <td class='border px-4 py-2'><?php echo $counter++; ?></td>
                                                <td class='border px-4 py-2'><?php echo $row['C_name']; ?></td>
                                                <td class='border px-4 py-2'><?php echo $row['C_description']; ?></td>
                                                <td class='border px-4 py-2'>
                                                    <img src="../uploads/<?php echo $row['C_image']; ?>" alt="<?php echo $row['C_name']; ?>" class="h-20 w-20 object-cover">
                                                </td> <!-- Displaying Image -->
                                                <td class='border px-4 py-2'>
                                                    <a href='category.php?delete=<?php echo $row['C_id']; ?>' class='bg-red-500 hover:bg-red-600 text-white py-1 px-4 rounded' onclick='return confirm("Are you sure you want to delete this category?")'>Delete</a>
                                                </td>
                                            </tr>
                                    <?php } } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Core JavaScript -->
<script src="../bower_components/jquery/dist/jquery.min.js"></script>
<script src="../bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
