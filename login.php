<?php
session_start();
include "db.php";

$message = "";
if(isset($_GET['registered'])){
    $message = "<span style='color:green;'>Registration successful! Please login.</span>";
}

if(isset($_GET['reset'])){
    $message = "<span style='color:green;'>Password updated successfully! Please login.</span>";
}

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];

    $sql = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($sql)>0){

        $user = mysqli_fetch_assoc($sql);

        if(password_verify($password,$user['password'])){

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['email'] = $user['email'];

            header("Location: dashboard.php");
            exit();

        }else{

           $message = "<span style='color:red;'>Incorrect password!</span>";

        }

    }else{

        $message = "<span style='color:red;'>Email not registered!</span>";

    }

}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/login.css">

</head>

<body>

<div class="container">

<div class="left">

<img src="images/login-illustration.png">

<h1>AI Powered Legal Assistant</h1>

<p>

Understand contracts, agreements and legal documents with the power of Artificial Intelligence.

</p>

</div>

<div class="right">

<div class="login-box">

<img src="images/logo.png" class="logo">

<h2>Welcome Back 👋</h2>

<p>Login to continue using LegalEase.</p>

<?php
if($message!=""){
    echo "<p style='text-align:center;margin-bottom:15px;font-weight:600;'>$message</p>";
}
?>

<form action="" method="POST">

<div class="input-box">

<i class="fa-solid fa-envelope"></i>

<input type="email"

name="email"

placeholder="Email Address"

required>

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

<div class="options">

<label>

<input type="checkbox">

Remember Me

</label>

<a href="forgot_password.php">Forgot Password?</a>

</div>

<button type="submit" name="login">
    Login
</button>

<div class="divider">

OR

</div>

<!--<a href="#" class="google">

<i class="fab fa-google"></i>

Continue with Google

</a>-->

<div class="register">

Don't have an account?

<a href="register.php">

Register

</a>

</div>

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
            this.classList.replace("fa-eye","fa-eye-slash");

        }else{

            input.type="password";
            this.classList.replace("fa-eye-slash","fa-eye");

        }

    });

});
</script>

</body>

</html>