<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-6 px-12">
        <div class="bg-white shadow-md rounded-lg p-6">
            <h1 class="text-2xl font-bold text-center text-gray-700">User Profile</h1>
            
            <!-- Profile Picture Section -->
            <div class="flex items-center justify-center mb-6">
                <label for="profile-picture" class="cursor-pointer">
                    <img id="profile-picture-preview" src="https://via.placeholder.com/150" alt="Profile Picture" 
                        class="w-32 h-32 rounded-full border-2 border-gray-300">
                    <input type="file" id="profile-picture" name="profile-picture" accept="image/*" 
                        class="hidden" onchange="previewProfilePicture(event)">
                </label>
            </div>
            
            <?php
            // Database connection
            $servername = "localhost"; // Update with your database server
            $username = "root";        // Update with your database username
            $password = "";            // Update with your database password
            $dbname = "restaurants";   // Database name

            // Create connection
            $conn = new mysqli($servername, $username, $password, $dbname);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Fetch data from signup table
            $sql = "SELECT signup_id, signup_name, signup_email FROM signup LIMIT 1"; // Fetch the first user for demonstration
            $result = $conn->query($sql);

            $name = "";
            $email = "";

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $name = $row['signup_name'];
                $email = $row['signup_email'];
            } else {
                echo "<p class='text-center text-red-500'>No users found</p>";
            }

            $conn->close();
            ?>
            
            <form method="POST" action="" class="mt-6">
                <!-- Name -->
                <div class="mb-4">
                    <label for="name" class="block text-gray-600">Name:</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-200">
                </div>
                
                <!-- Email -->
                <div class="mb-4">
                    <label for="email" class="block text-gray-600">Email:</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required class="mt-1 block w-full p-2 border border-gray-300 rounded-md focus:outline-none focus:ring focus:ring-blue-200">
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded-md hover:bg-blue-600 transition duration-200">Update Profile</button>
            </form>
            
            <div class="mt-4">
                <a href="../index.php" class="block text-center text-blue-500 hover:underline">Back to Home</a>
            </div>
        </div>
    </div>
    
    <script>
        function previewProfilePicture(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('profile-picture-preview');
                output.src = reader.result;
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>
