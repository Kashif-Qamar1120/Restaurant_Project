<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Form and Display</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap CSS -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="bower_components/metisMenu/dist/metisMenu.min.css" rel="stylesheet">
    <link href="dist/css/timeline.css" rel="stylesheet">
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <link href="bower_components/morrisjs/morris.css" rel="stylesheet">
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet">

</head>
<body class="bg-gray-100">

<div id="wrapper" class="flex">
    <?php include('includes/leftpanel.php'); ?>

    <div id="page-wrapper" class="flex-1 p-6">
        <div class="row">
            <div class="col-lg-12 my-4">
                <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg">
                    My Restaurant Add Products
                </h1>
            </div>
        </div>

        <div class="col-lg-8 mx-40">
            <div class="container mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-1 mx-8 my-2">
                    <div class="p-8 bg-white rounded-lg shadow-lg">
                        <h2 class="text-2xl font-bold mb-6 bg-gradient-to-r from-green-400 via-blue-500 to-purple-600 bg-clip-text text-transparent">
                            Add Product
                        </h2>

                        <form action="" method="POST" class="space-y-4" enctype="multipart/form-data">
                            <div>
                                <label for="profile_image" class="block text-sm font-medium text-gray-700 mb-2">Upload Product Image</label>
                                <div id="image-preview-container" class="w-30 h-32 mb-4 border border-gray-300 bg-gray-100 rounded-lg overflow-hidden flex justify-center items-center">
                                    <img id="image-preview" class="object-cover w-full h-full" src="" alt="Profile Image Preview" style="display:none;">
                                    <span id="image-placeholder" class="text-gray-400 text-center">No Image</span>
                                </div>
                                <div class="relative">
                                    <input type="file" id="profile_image" name="profile_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                                    <button type="button" class="w-[140px] px-4 py-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white rounded-md shadow-md hover:bg-indigo-600">Choose File</button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Product Name</label>
                                <input type="text" name="product_name" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Price</label>
                                <input type="number" name="price" required step="0.01" class="w-full px-4 py-2 border border-gray-300 rounded-md">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Category</label>
                                <select name="category" required class="w-full px-4 py-2 border border-gray-300 rounded-md">
                                    <option value="" selected disabled>Select Category</option>
                                    <?php 
                                    $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");
                                    $sql = "SELECT * FROM p_category";
                                    $result = mysqli_query($con, $sql);
                                    while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?php echo $row['C_id']; ?>"><?php echo $row['C_name']; ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Description</label>
                                <textarea name="description" rows="1" required class="w-full px-4 py-2 border border-gray-300 rounded-md"></textarea>
                            </div>

                            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-md">Add Product</button>
                        </form>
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

</body>
</html>

<?php
if (isset($_POST['product_name'], $_POST['price'], $_POST['category'], $_POST['description'], $_FILES['profile_image'])) {
    $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

    $product = $_POST['product_name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = $_POST['description'];

    $Image = $_FILES['profile_image']['name'];
    $Image_tmp = $_FILES['profile_image']['tmp_name'];
    move_uploaded_file($Image_tmp, "images-store/" . $Image);

    $stmt = $con->prepare("INSERT INTO add_product (p_name, p_price, p_category, p_description, p_image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sdiss", $product, $price, $category, $description, $Image);

    if ($stmt->execute()) {
        echo "<script>alert('Product added successfully!');</script>";
    } else {
        echo "<script>alert('Error: {$stmt->error}');</script>";
    }

    $stmt->close();
    mysqli_close($con);
}
?>
