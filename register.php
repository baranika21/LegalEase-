<?php

include "db.php";

$message = "";

if(isset($_POST['register'])){

    $fullname = mysqli_real_escape_string($conn,$_POST['fullname']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $mobile = mysqli_real_escape_string($conn,$_POST['mobile']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if($password != $confirm){

        $message = "Passwords do not match!";

    }
    else{

        $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($check)>0){

            $message = "Email already registered!";

        }
        else{

            $hashedPassword = password_hash($password,PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,"INSERT INTO users(full_name,email,phone,password)
            VALUES('$fullname','$email','$mobile','$hashedPassword')");

            if($insert){

                header("Location: login.php?registered=1");
                exit();

            }
            else{

                $message = "Registration failed!";

            }

        }

    }

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/register.css">

</head>

<body>
    
<div class="container">

    <!-- Left Side -->

    <div class="left">

        <img src="images/register-illustration.png" alt="Register Illustration">

        <h1>Join LegalEase</h1>

        <p>
            Create your free account and start simplifying legal documents using Artificial Intelligence.
        </p>

    </div>

    <!-- Right Side -->

    <div class="right">

        <div class="register-box">

            <img src="images/logo.png" class="logo" alt="Logo">

            <h2>Create Account</h2>

            <p>Register to access your AI Legal Assistant.</p>
            <?php

if($message!=""){

    echo "<p style='color:red;
    text-align:center;
    margin-bottom:15px;
    font-weight:600;'>$message</p>";

}

?>

            <form action="" method="POST">

                <div class="input-box">
                    <i class="fa-solid fa-user"></i>
                    <input type="text" name="fullname" placeholder="Full Name" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="input-box">
                    <i class="fa-solid fa-phone"></i>
                    <input type="text" name="mobile" placeholder="Mobile Number" required>
                </div>

               <div class="input-box">

    <i class="fa-solid fa-lock"></i>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Password"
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

                <div class="checkbox">

    <input type="checkbox" required>

    I agree to the

    <a href="#" id="openTerms">

        Terms & Conditions

    </a>

</div>

                <button type="submit" name="register">

    Create Account

</button>

                <div class="divider">
    OR
</div>

<!--<a href="#" class="google">
    <i class="fab fa-google"></i>
    Continue with Google
</a>-->

                <div class="login">

                    Already have an account?

                    <a href="login.php">

                        Login

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>
<!-- ================= TERMS & CONDITIONS POPUP ================= -->

<div id="termsModal" class="modal">

    <div class="modal-content">

        <span class="close">&times;</span>

        <h2>Terms & Conditions</h2>

        <p>

            Welcome to <b>LegalEase</b>.

        </p>

        <ul>

            <li>You must provide accurate registration information.</li>

            <li>Your uploaded legal documents remain private.</li>

            <li>AI-generated summaries are for informational purposes only.</li>

            <li>Do not upload illegal or copyrighted documents without permission.</li>

            <li>LegalEase is not a substitute for professional legal advice.</li>

            <li>Your account is protected by your password.</li>

        </ul>

        <button id="closeTerms">

            I Understand

        </button>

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

        }
        else{

            input.type="password";

            this.classList.remove("fa-eye-slash");
            this.classList.add("fa-eye");

        }

    });

});

</script>
<script>

const modal=document.getElementById("termsModal");

document.getElementById("openTerms").onclick=function(e){

e.preventDefault();

modal.style.display="flex";

};

document.getElementById("closeTerms").onclick=function(){

modal.style.display="none";

};

document.querySelector(".close").onclick=function(){

modal.style.display="none";

};

window.onclick=function(e){

if(e.target==modal){

modal.style.display="none";

}

};

</script>
</body>

</html>