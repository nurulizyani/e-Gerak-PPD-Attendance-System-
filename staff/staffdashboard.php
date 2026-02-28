<?php
session_start();

// Check if the user is logged in, if not, redirect to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: signin.php");
    exit();
}

include('..\config.php'); // Adjust the path if needed

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve staff information for the logged-in user
$userId = $_SESSION['user_id'];
$staffInfoQuery = "SELECT * FROM tblstaff WHERE staff_id = ?";
$stmt = $conn->prepare($staffInfoQuery);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $staffRow = $result->fetch_assoc();
    $nickname = $staffRow['StaffNickname'];
    $profilePicture = $staffRow['StaffPicProfile']; // Assuming the column name is ProfilePicture
} else {
    // Handle error if staff information is not found
    die("Error retrieving staff information");
}

// Retrieve staff names for dropdown
$staffNamesQuery = "SELECT DISTINCT StaffFullName FROM tblmovement";
$staffNamesResult = $conn->query($staffNamesQuery);

if ($staffNamesResult) {
    // Display JavaScript alert for successful retrieval of staff names
} else {
    // Display JavaScript alert for connection or retrieval error
    echo '<script>alert("Error retrieving staff names: ' . $conn->error . '");</script>';
}

// Retrieve staff movement records from the database with the latest Start Date at the top
$sql = "SELECT * FROM tblmovement ORDER BY StartDate DESC";
$result = $conn->query($sql);

if ($result) {
    // Display JavaScript alert for successful retrieval of movement records
} else {
    // Display JavaScript alert for connection or retrieval error
    echo '<script>alert("Error retrieving movement records: ' . $conn->error . '");</script>';
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
    <title>Staff Dashboard</title>
    <!-- Add your stylesheet link here -->
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");

        body {
            background-color: #c6e2e9;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
        }

        main {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            text-align: center; /* Align content in the center */
        }

        h2 {
        color: #4a7bed;
        margin-bottom: 10px; /* Add margin bottom to create space between h2 and dropdown */
        }

        /* Add the following styles to your existing stylesheet or in a <style> tag in the head of your HTML document */

        /* Styling for the dropdown */
        .dropdown select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
        }

        /* Add some margin to create space between the label and the dropdown */
        .dropdown label {
            margin-right: 10px;
        }

        /* Style for the selected option */
        .dropdown select option {
            background-color: #fff;
            color: #333;
        }

        /* Hover effect on dropdown options */
        .dropdown select option:hover {
            background-color: #f5f5f5;
        }

        /* Styling for the table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
            border: 1px solid #ddd; /* Added border property */
        }

        th {
            background-color: #4a7bed;
            color: #fff;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        /* Add these styles to your existing stylesheet or in a <style> tag in the head of your HTML document */

        /* Styling for the profile container */
        .profile-container {
            display: flex;
            align-items: center;
            margin-bottom: 15px; /* Add margin to create space between profile and other content */
            margin-top: 15px;
        }

        /* Styling for the profile picture */
        .profile-picture {
            max-width: 130px;
            max-height: 130px;
            border-radius: 50%; /* Make it round */
            margin-right: 20px; /* Add margin to create space between picture and greeting */
            margin-left: 30px;
        }

        /* Styling for the greeting */
        .greeting {
            text-align: left; /* Align greeting text to the left of the profile picture */
        }

    </style>
</head>
<body>
    <?php include('includestaff\staffheader.php'); ?>
    <?php include('includestaff\leftnavbar.php'); ?>

    <main>
        <div class="profile-container">
            <?php if (!empty($profilePicture)) : ?>
                <img src="<?php echo $profilePicture; ?>" alt="Profile Picture" class="profile-picture">
            <?php else : ?>
                <!-- Default image or alternative content if no profile picture available -->
                <p>No profile picture available</p>
            <?php endif; ?>

            <div class="greeting">
                <h2>Welcome to our company, <?php echo $nickname; ?>!</h2>
            </div>
        </div>
    </main>

    <main>
        <h2>Staff Movement Records</h2>
        
        <div class="dropdown">
            <label for="staffDropdown">Select Staff:</label>
            <select id="staffDropdown" onchange="filterStaff()">
                <option value="">All Staff</option>
                <?php
                while ($staffRow = $staffNamesResult->fetch_assoc()) {
                    echo "<option value=\"" . $staffRow['StaffFullName'] . "\">" . $staffRow['StaffFullName'] . "</option>";
                }
                ?>
            </select>
        </div>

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
                    echo "<td>" . (isset($row['StaffFullName']) ? $row['StaffFullName'] : '') . "</td>";
                    echo "<td>" . (isset($row['StartDate']) ? $row['StartDate'] : '') . "</td>";
                    echo "<td>" . (isset($row['EndDate']) ? $row['EndDate'] : '') . "</td>";
                    echo "<td>" . (isset($row['Place']) ? $row['Place'] : '') . "</td>";
                    echo "<td>" . (isset($row['Program']) ? $row['Program'] : '') . "</td>";
                    echo "<td><img src='" . (isset($row['MovementPicture']) ? $row['MovementPicture'] : '') . "' alt='Movement Picture' style='max-width: 100px; max-height: 100px; display: block; margin: auto;'></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </main>

    <script>
        function filterStaff() {
            var selectedStaff = document.getElementById("staffDropdown").value;
            var table = document.querySelector("table");
            var rows = table.getElementsByTagName("tbody")[0].getElementsByTagName("tr");

            for (var i = 0; i < rows.length; i++) {
                var fullNameColumn = rows[i].getElementsByTagName("td")[0];
                if (selectedStaff === "" || fullNameColumn.innerText === selectedStaff) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        }
    </script>
</body>
</html>
