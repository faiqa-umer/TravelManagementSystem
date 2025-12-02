<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Sign Up - Travel Management System</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background-image: url("images/bg_image.jpg");
            background-size: cover;      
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
        <!-- PHP tag -->
    <?php
        include('authentication/config.php');

        if(isset($_POST['signup'])){

            $full_name = trim($_POST['full_name']);
            $email = trim($_POST['email']);
            $phone = trim($_POST['phone']);
            $password = $_POST['password'];

            // Password validations
            if(strlen($password) < 8){
                echo "<script>
                alert('Password must be at least 8 characters long');
                 window.location.href='authentication/signup.php';
                 </script>";
                exit;
            }
            if(!preg_match('/[A-Z]/', $password)){
                echo "<script>
                alert('Password must contain at least 1 uppercase letter');
                 window.location.href='authentication/signup.php';
                 </script>";
                exit;
            }
            if(!preg_match('/[a-z]/', $password)){
                echo "<script>
                alert('Password must contain at least 1 lowercase letter'); 
                window.location.href='authentication/signup.php';
                </script>";
                exit;
            }
            if(!preg_match('/[!@#$%^&*()_+]/', $password)){
                echo "<script>
                alert('Password must contain at least 1 special character'); 
                window.location.href='authentication/signup.php';
                </script>";
                exit;
            }

            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Check username exists
            $checkUser = "SELECT * FROM users WHERE full_name='$full_name'";
            $resultUser = mysqli_query($conn, $checkUser);

            if(mysqli_num_rows($resultUser) > 0){
                echo "<script>
                alert('Username already exists'); 
                window.location.href='authentication/signup.php';
                </script>";
                exit;
            }

            // Check email exists
            $checkEmail = "SELECT * FROM users WHERE email='$email'";
            $resultEmail = mysqli_query($conn, $checkEmail);

            if(mysqli_num_rows($resultEmail) > 0){
                echo "<script>
                alert('Email already exists'); 
                window.location.href='authentication/signup.php';
                </script>";
                exit;
            }

            // Insert into database
            $sql = "INSERT INTO users(full_name, email, phone, password, role)
                    VALUES('$full_name', '$email', '$phone', '$hashedPassword', 'user')";

            if(mysqli_query($conn, $sql)){
                echo "<script>
                alert('Signup successful!'); 
                window.location.href='authentication/login.php';
                </script>";
            } else {
                echo "Database Error: " . mysqli_error($conn);
            }
        }
        ?>

    <!-- HTML -->
    <div class="box">
        <h2>Create Account</h2>
        <form id="signupForm" action="signup.php" method="POST">
            <input type="text" name="full_name" placeholder="Full Name" required>

            <input type="email" name="email" placeholder="Email Address" required>

            <input type="tel" name="phone" placeholder="Phone Number" minlength="10" maxlength="15">

            <input type="password" name="password" placeholder="Create Password" required>

            <button type="submit" name="signup">Sign Up</button>
        </form>

        <p class="bottom-text">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>