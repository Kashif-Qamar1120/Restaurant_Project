<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Restaurant Table Booking</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Bootstrap Core CSS -->
    <link href="bower_components/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="bower_components/font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
</head>

<body class="bg-gray-100">

<div id="wrapper" class="flex">
    <?php include ('includes/leftpanel.php'); ?>

 
    <div id="page-wrapper" class="flex-1 p-6">
        <div class="row">
          
            <div class="col-lg-12 my-4">
                <h1 class="text-4xl font-bold bg-gradient-to-br from-indigo-400 to-purple-500 text-white text-center py-8 rounded-lg shadow-lg">
                    My Restaurant Table Booking
                </h1>
            </div>
        </div>

      
        <div class="row">
            <div class="col-lg-12">
                <?php
                
                $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

                
                $sql = "SELECT * FROM book_table";
                $result = mysqli_query($con, $sql) or die("Query Unsuccessful");

                if (mysqli_num_rows($result) > 0) {
                ?>
                <div class="p-8 bg-gradient-to-br from-purple-400 via-pink-500 to-red-500 text-white rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold mb-6">Booked Tables</h2>

                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow-lg text-gray-800">
                            <thead>
                                <tr class="bg-gray-200 text-left">
                                    <th class="py-3 px-6 font-semibold">#</th>
                                    <th class="py-3 px-6 font-semibold">Name</th>
                                    <th class="py-3 px-6 font-semibold">Email</th>
                                    <th class="py-3 px-6 font-semibold">Phone</th>
                                    <th class="py-3 px-6 font-semibold">Date</th>
                                    <th class="py-3 px-6 font-semibold">Time</th>
                                    <th class="py-3 px-6 font-semibold">People</th>
                                    <th class="py-3 px-6 font-semibold">Message</th>
                                    <th class="py-3 px-6 font-semibold">Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = 1; 
                                while ($row = mysqli_fetch_assoc($result)) { ?>
                                    <tr class="border-b border-gray-200 hover:bg-gray-100 transition-colors">
                                        <td class="py-3 px-6"><?php echo $counter++; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_name']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_email']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_phone']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_date']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_time']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_people']; ?></td>
                                        <td class="py-3 px-6"><?php echo $row['T_message']; ?></td>
                                        <td class="py-3 px-6">
                                            <a href="booktable.php?delete=<?php echo $row['T_id']; ?>" 
                                               class="bg-red-500 hover:bg-red-600 text-white py-1 px-4 rounded" 
                                               onclick="return confirm('Are you sure you want to delete this booking?')">
                                               Delete
                                            </a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php
                } else {
                    echo "<h1 class='text-center text-white'>No Booked Tables Found</h1>";
                }
                mysqli_close($con);
                ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']); 

    $con = mysqli_connect("localhost", "root", "", "restaurants") or die("Connection Failed");

    $sql = "DELETE FROM book_table WHERE T_id = {$id}";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Booked Table Deleted Successfully!'); window.location.href='booktable.php';</script>";
    } else {
        die("Query unsuccessful: " . mysqli_error($con));
    }

    mysqli_close($con);
}
?>
