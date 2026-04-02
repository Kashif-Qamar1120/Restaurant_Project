<?php 
// Establishing connection
$con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

// Check if form data and file are set
if (isset($_POST['chef_name'], $_POST['chef_position'], $_POST['chef_description'], $_FILES['chef_image'])) {
    // Escape variables for safe SQL insertion
    $name = mysqli_real_escape_string($con, $_POST['chef_name']);
    $position = mysqli_real_escape_string($con, $_POST['chef_position']);
    $description = mysqli_real_escape_string($con, $_POST['chef_description']);

    // Handling the uploaded image
    $Image = $_FILES['chef_image']['name'];
    $Image_tmp = $_FILES['chef_image']['tmp_name'];
    $upload_directory = "images-store/";

    // Ensure the images-store directory exists
    if (!is_dir($upload_directory)) {
        mkdir($upload_directory, 0777, true);  // Create directory if not exists
    }

    // Move the uploaded file to the images-store directory
    if (move_uploaded_file($Image_tmp, $upload_directory . $Image)) {
        // File moved successfully, proceed with database insertion
        $sql = "INSERT INTO chiefs (chef_name, chef_position, chef_description, chef_image) 
                VALUES ('$name', '$position', '$description', '$Image')";
        $result = mysqli_query($con, $sql) or die("Query unsuccessful");

        // Redirect with success message
        header("Location: ../chefs.php?status=success&message=Record added successfully!");
        exit();  // Ensure no further code is executed after redirect
    } else {
        // Redirect with failure message for image upload
        header("Location: ../chefs.php?status=error&message=Failed to upload image.");
        exit();
    }

    // Closing the connection
    mysqli_close($con);
} else {
    // Redirect with failure message for missing form fields
    header("Location: ../chefs.php?status=error&message=Please fill out all fields and upload an image.");
    exit();
}
?>
