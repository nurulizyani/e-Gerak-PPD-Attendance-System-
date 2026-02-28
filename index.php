<?php
session_start();

// Set the time zone to match your application's time zone
date_default_timezone_set('Asia/Kuala_Lumpur'); // Replace 'Your_Timezone' with the actual time zone

include('config.php');

// Establish the database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set the time zone for the database session (if needed)
$conn->query("SET time_zone = '+08:00';"); // Use the corresponding offset for Kuala Lumpur time zone

// Get the current date
$currentDate = date('Y-m-d');

// Retrieve staff movement records for the current day
$sql = "SELECT * FROM tblmovement WHERE DATE(StartDate) = '$currentDate' ORDER BY StartDate DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
    <title>e-Gerak Home</title>
    <!-- Add your stylesheet link here -->
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");

        body {
            background-color: #c6e2e9;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
            overflow: hidden;
        }

        header {
            background-color: #4a7bed;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        h1 {
            color: #fff;
            margin: 0;
            margin-left: 15px;
        }

        nav {
            text-align: center;
            margin-top: 20px;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            padding: 10px 15px;
            display: inline-block;
            border: 1px solid #fff;
            border-radius: 5px;
            margin: 0 10px;
            margin-bottom: 15px;
        }

        nav a:hover {
            background-color: #fff;
            color: #4a7bed;
        }

        main {
            max-width: 1200px;
            margin: 20px auto;
            margin-top: 85px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        /* Styling for the table container */
        .table-container {
            max-height: 500px; /* Set the maximum height for the table container */
            overflow-y: auto; /* Enable vertical scrollbar when needed */
        }

        h2 {
            color: #4a7bed;
            margin-bottom: 10px;
        }

        /* Styling for the table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        /* Hide the vertical scrollbar */
        .table-container::-webkit-scrollbar {
            width: 0.1em;
        }

        .table-container::-webkit-scrollbar-thumb {
            background-color: #4a7bed;
        }

        .table-container::-webkit-scrollbar-track {
            background: transparent;
        }

        /* Enable overlay scrolling for Webkit browsers */
        .table-container {
            overflow: overlay;
            scrollbar-width: thin;
            scroll-behavior: smooth;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4a7bed;
            color: #fff;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        /* Added a style for 'no-image' */
        .no-image {
            color: #777;
        }

        video {
            position: fixed;
            top: 50%;
            left: 50%;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            transform: translate(-50%, -50%);
            z-index: -1;
        }
    </style>
</head>
<body>
    <video autoplay muted loop>
        <source src="images/background.mp4" type="video/mp4">
    </video>
    <header>
        <h1>e-Gerak</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="signin.php">Sign In</a>
            <a href="adminsignin.php">Admin</a>
        </nav>
    </header>

    <main>
        <div class="table-container">
            <h2>Staff Movements</h2>
            <table border="1">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Place</th>
                        <th>Program</th>
                        <th>Movement Picture</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Loop through each record and display in the table
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";

                        // Check if the keys exist before using them
                        echo "<td>" . htmlspecialchars(isset($row['StaffFullName']) ? $row['StaffFullName'] : '') . "</td>";
                        echo "<td>" . htmlspecialchars(isset($row['StartDate']) ? $row['StartDate'] : '') . "</td>";
                        echo "<td>" . htmlspecialchars(isset($row['EndDate']) ? $row['EndDate'] : '') . "</td>";
                        echo "<td>" . htmlspecialchars(isset($row['Place']) ? $row['Place'] : '') . "</td>";
                        echo "<td>" . htmlspecialchars(isset($row['Program']) ? $row['Program'] : '') . "</td>";

                        // Display the image if available
                        echo "<td>";
                        if (isset($row['MovementPicture']) && !empty($row['MovementPicture'])) {
                            echo '<img src="uploads/' . $row['MovementPicture'] . '" alt="Movement Picture" style="max-width: 100px; max-height: 100px; display: block; margin: auto;">';
                        } else {
                            echo "No Image";
                        }
                        echo "</td>";

                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
