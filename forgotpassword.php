<?php
session_start();

include('config.php'); // Adjust the path if needed

// Check if the connection is successful
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Process the form submission

    $staffEmail = mysqli_real_escape_string($conn, $_POST['staffEmail']);
    $newPassword = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $confirmPassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    // Validate email
    if (!filter_var($staffEmail, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format";
    } else {
        // Check if the email exists in the database
        $checkEmailQuery = "SELECT staff_id FROM tblstaff WHERE StaffEmail = '$staffEmail'";
        $result = $conn->query($checkEmailQuery);

        if ($result->num_rows > 0) {
            // Email exists, update the password
            if ($newPassword == $confirmPassword) {
                // Hash the new password before updating
                $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

                $updatePasswordQuery = "UPDATE tblstaff SET StaffPassword = '$hashedPassword' WHERE StaffEmail = '$staffEmail'";
                if ($conn->query($updatePasswordQuery) === TRUE) {
                    $success = "Password updated successfully";
                } else {
                    $error = "Error updating password: " . $conn->error;
                }
            } else {
                $error = "New password and confirm password do not match";
            }
        } else {
            $error = "Email not found";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <!-- Add your stylesheet link here -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
    <style>
        @import url("https://fonts.googleapis.com/css2?family=Poppins:wght@200;300;400;500;600;700;800&display=swap");

        body {
            background-color: #c6e2e9;
            margin: 0;
            padding: 0;
            font-family: "Poppins", sans-serif;
        }

        main {
            width: 100%;
            min-height: 100vh;
            overflow: hidden;
            background-color: #c6e2e9;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .box {
            position: relative;
            width: 100%;
            max-width: 550px;
            height: auto;
            background-color: #fff;
            border-radius: 2rem;
            box-shadow: 0 60px 40px -30px rgba(0, 0, 0, 0.27);
            overflow: hidden;
        }

        .inner-box {
            position: static;
            transform: none;
            width: revert;
            height: revert;
            padding: 2rem;
        }

        .forms-wrap {
            position: revert;
            width: 100%;
            height: auto;
        }

        form {
            max-width: revert;
            padding: 1.5rem 2.5rem 2rem;
            transition: transform 0.8s ease-in-out, opacity 0.45s linear;
            background-color: #fff;
            border-radius: 2rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            display: gridline;
        }

        .logo img {
            width: 60px;
            margin-right: 0.3rem;
        }

        .logo h4 {
            font-size: 1.8rem;
            margin-top: 23px;
            letter-spacing: -0.5px;
            color: #151111;
            padding-top: 10px;
        }

        .home-icon {
            width: 24px; /* Adjust the width as needed */
            font-size: 24px; /* Adjust the font size to make the icon bigger */
            margin-right: 10px;
            cursor: pointer;
        }

        .heading {
            margin: 2rem 0;
        }

        .actual-form {
            padding: 2rem;
        }

        .input-wrap {
            position: relative;
            height: 37px;
            margin-bottom: 2rem;
        }

        .input-field {
            position: absolute;
            width: 100%;
            height: 100%;
            background: none;
            border: none;
            outline: none;
            border-bottom: 1px solid #bbb;
            padding: 0;
            font-size: 0.95rem;
            color: #151111;
            transition: 0.4s;
        }

        label {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.95rem;
            color: #bbb;
            pointer-events: none;
            transition: 0.4s;
        }

        .input-field.active {
            border-bottom-color: #151111;
        }

        .input-field.active + label {
            font-size: 0.75rem;
            top: -2px;
        }

        .sign-btn {
            display: inline-block;
            width: 100%;
            height: 43px;
            background-color: #151111;
            color: #fff;
            border: none;
            cursor: pointer;
            border-radius: 0.8rem;
            font-size: 0.8rem;
            margin-bottom: 2rem;
            transition: 0.3s;
        }

        .sign-btn:hover {
            background-color: #8371fd;
        }

        .text {
            color: #bbb;
            font-size: 0.7rem;
        }

        .text a {
            color: #bbb;
            transition: 0.3s;
        }

        .text a:hover {
            color: #8371fd;
        }
    </style>
</head>
<body>  
    <main>
        <div class="box">
            <div class="inner-box">
                <div class="forms-wrap">
                    <!-- Forgot Password form -->
                    <form action="forgotpassword.php" method="post" autocomplete="off">
                        <div class="logo">
                            <a href="index.php">
                                <i class="fas fa-home home-icon"></i>
                            </a>
                            <img src="./images/Logo Jata KPM 01PPDKT-hitam (4) (1).png" alt="e-gerak" />
                            <h4>e-Gerak</h4>
                        </div>

                        <div class="heading">
                            <h2>Forgot Password</h2>
                        </div>

                        <div class="actual-form">
                            <div class="input-wrap">
                                <input type="email" name="staffEmail" class="input-field" required>
                                <label>Email</label>
                            </div>

                            <div class="input-wrap">
                                <input type="password" name="newPassword" class="input-field" required>
                                <label>New Password</label>
                            </div>

                            <div class="input-wrap">
                                <input type="password" name="confirmPassword" class="input-field" required>
                                <label>Confirm Password</label>
                            </div>

                            <input type="submit" name="resetPassword" value="Reset Password" class="sign-btn">
                        </div>

                        <div class="text">
                            <a href="signin.php">Remembered your password? Sign in</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
