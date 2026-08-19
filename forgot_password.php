<?php
include "db.php";

$message = "";

if(isset($_POST['reset'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);

    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check)>0){

        header("Location: reset_password.php?email=".$email);
        exit();

    }else{

        $message = "Email not found.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Forgot Password | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/forgot.css">

</head>

<body>

<div class="container">

    <!-- Left Side -->

    <div class="left">

        <img src="images/forgot-illustration.png" alt="Forgot Password">

        <h1>Forgot Your Password?</h1>

        <p>

            Don't worry! Enter your registered email address and we'll help you reset your password securely.

        </p>

    </div>

    <!-- Right Side -->

    <div class="right">

        <div class="forgot-box">

            <img src="images/logo.png" class="logo" alt="LegalEase Logo">

            <h2>Reset Password</h2>

            <p>

                Enter your registered email address.

            </p>
<?php
if($message!=""){
    echo "<p style='color:red;text-align:center;margin-bottom:15px;font-weight:600;'>$message</p>";
}
?>
            <form action="" method="POST">

                <div class="input-box">

                    <i class="fa-solid fa-envelope"></i>

                    <input
                    type="email"
                    name="email"
                    placeholder="Registered Email Address"
                    required>

                </div>

                <button type="submit" name="reset">

                     Reset

                </button>

                <div class="divider">

                    OR

                </div>

                <div class="back">

                    Remember your password?

                    <a href="login.php">

                        Login

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

</body>

</html>