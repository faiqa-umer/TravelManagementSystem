<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LogIn - travel management system</title>
    <!-- <link rel="stylesheet" href="signup_login.css"> -->

    <style>
        body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-image: url("images/bg_image.jpg");
        background-size: cover;     
        background-repeat: no-repeat; 
        background-position: center;  
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

        .box {
            background: white;
            padding: 30px;
            width: 380px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.2);
        }
        .box h2{
            text-align: center;
            color: #0077b6;
            margin-bottom: 20px;
        }
        .box input{
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }
        .box button{
            width: 100%;
            padding: 12px;
            background-color: #0077b6;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .box button:hover{
            background-color: #005f8a;
        }
        .bottom-text {
            text-align: center;
            margin-top: 10px;
            font-size: 14px;
        }
        .bottom-text a {
            color: #0077b6;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <?php
        session_start();
        include 'authentication/config.php'; 

        if(isset($_POST['login'])){
            
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Check if email exists
            $sql = "SELECT * FROM users WHERE email = '$email'";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result) === 1){
                $row = mysqli_fetch_assoc($result);

                // Verify password
                if(password_verify($password, $row['password'])){

                    // Save user info in session
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['full_name'] = $row['full_name'];
                    $_SESSION['role'] = $row['role'];

                    // Role Based Redirect
                    if($row['role'] == "admin"){
                        header("Location: admin/admin_dashboard.php");
                        exit();
                    } else {
                        header("Location: user/user_dashboard.php");
                        exit();
                    }

                } else {
                    $error = "Incorrect password!";
                }

            } else {
                $error = "User not found!";
            }
        }
        ?>


    <div class="box">
        <h2>Login</h2>
        <form action="login.php" method="POST">
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>

            <button type="submit" name="login">Log In</button>
        </form>
</body>
</html>