<?php

include "db.php";

$message = "";

if(!isset($_GET['email'])){
    header("Location: forgot.php");
    exit();
}

$email = mysqli_real_escape_string($conn,$_GET['email']);

if(isset($_POST['update'])){

    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){

        $message = "Passwords do not match!";

    }
    else{

        $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

        $update = mysqli_query($conn,"UPDATE users SET password='$hashedPassword' WHERE email='$email'");

        if($update){

            header("Location: login.php?reset=1");
            exit();

        }
        else{

            $message = "Unable to update password.";

        }

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reset Password | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/reset_password.css">

</head>

<body>

<div class="container">

    <div class="left">

        <img src="images/forgot-illustration.png">

        <h1>Create New Password</h1>

        <p>

            Enter a new password for your LegalEase account.

        </p>

    </div>

    <div class="right">

        <div class="reset-box">

            <img src="images/logo.png" class="logo">

            <h2>Reset Password</h2>

            <p>Create a strong password.</p>

            <?php

            if($message!=""){

                echo "<p style='color:red;
                text-align:center;
                margin-bottom:15px;
                font-weight:600;'>$message</p>";

            }

            ?>

            <form method="POST">

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="New Password"
                    required>

                    <i class="fa-solid fa-eye togglePassword" data-target="password"></i>

                </div>

                <div class="input-box">

                    <i class="fa-solid fa-lock"></i>

                    <input
                    type="password"
                    id="confirmPassword"
                    name="confirm_password"
                    placeholder="Confirm Password"
                    required>

                    <i class="fa-solid fa-eye togglePassword" data-target="confirmPassword"></i>

                </div>

                <button type="submit" name="update">

                    Update Password

                </button>

            </form>

        </div>

    </div>

</div>

<script>

document.querySelectorAll(".togglePassword").forEach(function(icon){

    icon.addEventListener("click",function(){

        let input=document.getElementById(this.dataset.target);

        if(input.type==="password"){

            input.type="text";

            this.classList.remove("fa-eye");
            this.classList.add("fa-eye-slash");

        }else{

            input.type="password";

            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");

        }

    });

});

</script>

</body>

</html>