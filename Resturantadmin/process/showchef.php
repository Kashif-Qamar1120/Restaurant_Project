<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - Add Chef</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="../bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="../bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body>
    <div id="wrapper">
        <nav>
            <div class="navbar-default sidebar" role="navigation" style="background: linear-gradient(135deg, #667eea, #764ba2); height: auto; margin:0px; padding: 20px;">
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
                        <li><a href="../chefs.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> </a></li>
                        <!-- <li><a href="contact.php" style="display: flex; align-items: center; color: #fff; padding: 10px; border-radius: 5px; margin-bottom: 10px; transition: background-color 0.3s;"><i class="fa fa-edit fa-fw" style="margin-right: 10px;"></i> View Contacts</a></li> -->
                    </ul>
                </div>
            </div>
        </nav>

        <div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 my-4">
            <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg">
                View all Chef's
            </h1>
        </div>
    </div>

    <div class="flex justify-center items-center">
        <div class="col-lg-12">
            <div class="panel panel-default">
                
                <div class="panel-body">
                    <!-- Scrollable Container -->
                    <div class="overflow-y-auto max-h-[475px]">
                        <table class="table table-striped table-bordered text-center">
                            <thead>
                                <tr>
                                    <th>S_no</th>
                                    <th>Chef Image</th>
                                    <th>Chef Name</th>
                                    <th>Position</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection failed");

                                if (isset($_GET['delete'])) {
                                    $chef_id = $_GET['delete'];
                                    $delete_query = "DELETE FROM chiefs WHERE chef_id = $chef_id";
                                    mysqli_query($con, $delete_query);
                                }

                                $result = mysqli_query($con, "SELECT * FROM chiefs");
                                $counter = 1;

                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "
                                        <tr>
                                            <td>" . $counter++ . "</td>
                                            <td><img src='./images-store/" . $row['chef_image'] . "' alt='" . $row['chef_name'] . "' style='width: 100px; height: 70px; object-fit: cover;'></td>
                                            <td>" . $row['chef_name'] . "</td>
                                            <td>" . $row['chef_position'] . "</td>
                                            <td>" . $row['chef_description'] . "</td>
                                            <td>
                                                <a href='?delete=" . $row['chef_id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this chef?\")'>Delete</a>
                                            </td>
                                        </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center'>No chefs available.</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div> <!-- End of scrollable container -->
                </div>
            </div>
        </div>
    </div>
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
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                    placeholder.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
                preview.style.display = 'none';
                placeholder.style.display = 'block';
            }
        }
    </script>

    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>

</html>
