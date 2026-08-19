<?php

session_start();

session_destroy();

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Logout | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="css/logout.css">

</head>

<body>

<div class="logout-container">

<div class="logout-card">

<div class="icon">

✅

</div>

<h1>

Logged Out Successfully

</h1>

<p>

Thank you for using <strong>LegalEase</strong>.

</p>

<p>

Redirecting to Home Page...

</p>

<a href="index.php" class="login-btn">

Go to Home

</a>

</div>

</div>

<script src="js/logout.js"></script>

</body>

</html>