<?php
session_start();
include "config.php";

// Only user access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: <authentication/login.php");
    exit();
}

$user_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Travel Management System</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: arial, sans-serif;
            background-image: url("images/bg_image.jpg");
            background-size: cover;     
            background-repeat: no-repeat; 
            background-position: center;  
            height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .header {
            color: #0a1f29ff;
            font-size: 40px;
            font-weight: 700;
            text-align: center;
            padding: 20px 0;
            margin-top:30px;
        }
        .profile-box {
            background: rgba(255,255,255,0.6);
            padding: 20px;
            border-radius: 15px;
            color: #0a1f29ff;
            display: flex;
            align-items: center;
            gap: 15px;
            margin: 20px auto;
            max-width: 900px;
            border: 1px solid rgba(0,0,0,0.12);
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            max-width: 900px;
            margin: 20px auto;
        }
        .card {
            height: 150px;
            border-radius: 18px;
            background: rgba(255,255,255,0.75);
            border: 1px solid rgba(0,0,0,0.12);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0a1f29ff;
            text-decoration: none;
            font-size: 20px;
            font-weight: 600;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            text-align: center;
        }
        .card:hover {
            background: white;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
        }
    </style>
</head>
<body>
    <div class="header">Welcome, <?php echo $user_name; ?>!</div>
    <div class="grid">
        <a href="view_packages.php" class="card">View Packages</a>
        <a href="book_package.php" class="card">Book Package</a>
        <a href="my_bookings.php" class="card">My Bookings</a>
        <a href="edit_profile.php" class="card">Edit Profile</a>
        <a href="logout.php" class="card">Logout</a>
    </div>
</body>
</html>
