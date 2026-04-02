<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Admin - Add Chef</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Core CSS -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="dist/css/sb-admin-2.css" rel="stylesheet">
    <!-- Custom Fonts -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body>
    <div id="wrapper">
        <nav>
            <?php include('includes/leftpanel.php'); ?>
        </nav>

        <div id="page-wrapper">
            <div class="row">
                <div class="col-lg-12 my-4">
                    <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg">
                        Add a New Chef
                    </h1>
                </div>
            </div>

            <!-- Centered Form Section -->
            <div class="flex justify-center">
                <!-- Chef Card Form -->
                <div class="w-full max-w-[520px]">
                    <div class="panel panel-default shadow-lg rounded-lg">
                        <div class="panel-heading text-center text-xl font-semibold bg-gray-100 py-4 rounded-t-lg">
                            Enter Chef Information
                        </div>
                        <div class="panel-body p-6">
                            <form action="./process/chefpost.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                                <div>
                                    <label for="profile_image" class="block text-sm font-medium text-gray-700 mb-2">Upload Product Image</label>
                                    <div id="image-preview-container" class="w-30 h-32 mb-4 border border-gray-300 bg-gray-100 rounded-lg overflow-hidden flex justify-center items-center">
                                        <img id="image-preview" class="object-cover w-full h-full" src="" alt="Profile Image Preview" style="display:none;" name="Image">
                                        <span id="image-placeholder" class="text-gray-400 text-center">No Image</span>
                                    </div>
                                    <div class="relative">
                                        <input type="file" id="profile_image" name="chef_image" accept="image/*" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" onchange="previewImage(event)">
                                        <button type="button" class="w-[140px] px-4 py-2 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 text-white rounded-md shadow-md hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 font-bold">Choose File</button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Chef Name</label>
                                    <input type="text" name="chef_name" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Position</label>
                                    <input type="text" name="chef_position" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Description</label>
                                    <textarea name="chef_description" rows="2" required class="w-full px-4 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
                                </div>
                                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-md font-semibold hover:bg-blue-600 transition">Add Chef's</button>
                            </form>
                        </div>
                        <div class="p-6">
                           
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
                reader.onload = function (e) {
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
    
    <!-- Bootstrap Core JavaScript -->
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>

</html>
