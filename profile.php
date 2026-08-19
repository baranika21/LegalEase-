<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user_id=$_SESSION['user_id'];
$sql="SELECT * FROM users WHERE id='$user_id'";

$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);
if(isset($_POST['full_name'])){

    $name=mysqli_real_escape_string($conn,$_POST['full_name']);
    $email=mysqli_real_escape_string($conn,$_POST['email']);
    $phone=mysqli_real_escape_string($conn,$_POST['phone']);

    $imageName=$user['profile_image'];

    if(isset($_FILES['profile_image']) && $_FILES['profile_image']['error']==0){

        $ext=pathinfo($_FILES['profile_image']['name'],PATHINFO_EXTENSION);

        $imageName=time().".".$ext;

        move_uploaded_file(
            $_FILES['profile_image']['tmp_name'],
            "images/".$imageName
        );

    }

    mysqli_query($conn,"
    UPDATE users
    SET
    full_name='$name',
    email='$email',
    phone='$phone',
    profile_image='$imageName'
    WHERE id='$user_id'
    ");

    $_SESSION['user_name']=$name;

    header("Location: profile.php");

    exit();
}



?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Profile | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/profile.css">

</head>

<body>

<div class="container">

<!-- Sidebar -->

<aside class="sidebar">

<div class="logo">

<img src="images/logo.png">

<h2>LegalEase</h2>

</div>
<ul>

<li><a href="dashboard.php"><i class="fa-solid fa-house"></i> Dashboard</a></li>

<li><a href="upload.php"><i class="fa-solid fa-cloud-arrow-up"></i> Upload</a></li>

<li><a href="summary.php"><i class="fa-solid fa-file-lines"></i> Summary</a></li>

<li><a href="document.php"><i class="fa-solid fa-book-open"></i> Document Viewer</a></li>

<li><a href="chat.php"><i class="fa-solid fa-comments"></i> AI Chat</a></li>

<li><a href="compare.php"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li class="active"><a href="#"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</aside>

<!-- Main -->

<main class="content">

<div class="topbar">

<div>

<h1>My Profile</h1>

<p>Manage your LegalEase account information.</p>

</div>

<div class="profile-top">

<img src="images/<?php echo $user['profile_image']; ?>">

<span><?php echo htmlspecialchars($user['full_name']); ?></span>

</div>

</div>

<!-- ================= PROFILE CARD ================= -->

<div class="profile-container">

<div class="profile-card">

<div class="profile-image">

<img src="images/<?php echo htmlspecialchars($user['profile_image']); ?>" alt="User">



</div>

<div class="profile-details">

<h2><?php echo htmlspecialchars($user['full_name']); ?></h2>

<p>

<i class="fa-solid fa-envelope"></i>

<?php echo htmlspecialchars($user['email']); ?>

</p>

<p>

<i class="fa-solid fa-phone"></i>

<?php echo htmlspecialchars($user['phone']); ?>

</p>

</div>

</div>

<!-- ================= EDIT PROFILE ================= -->

<div class="edit-profile">

<h2>

<i class="fa-solid fa-user-pen"></i>

Edit Profile

</h2>

<form action="" method="POST" enctype="multipart/form-data">

<div class="form-grid">

<div class="input-group">

<label>Full Name</label>

<input
type="text"
name="full_name"
value="<?php echo htmlspecialchars($user['full_name']); ?>">
</div>

<div class="input-group">

<label>Email Address</label>

<input
type="email"
name="email"
value="<?php echo htmlspecialchars($user['email']); ?>">

</div>
<div class="input-group">

<label>Profile Photo</label>

<label class="change-photo-btn">

<i class="fa-solid fa-camera"></i>

Choose Photo

<input
type="file"
name="profile_image"
accept="image/*"
style="display:none;">

</label>

</div>

<div class="input-group">

<label>Phone Number</label>

<input
type="text"
name="phone"
value="<?php echo htmlspecialchars($user['phone']); ?>">

</div>

<div class="input-group">

<label>New Password</label>

<input
type="password"
name="password"
placeholder="Enter new password">

</div>

<div class="input-group">

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
placeholder="Confirm password">

</div>

</div>

<button
type="submit"
class="save-btn">

<i class="fa-solid fa-floppy-disk"></i>

Save Changes

</button>

</form>

</div>

</div>
<!-- ================= ACCOUNT STATISTICS ================= -->

<div class="stats-grid">

<div class="stat-card">

<i class="fa-solid fa-file-lines"></i>

<?php

$count = mysqli_query($conn,
"SELECT COUNT(*) AS total FROM documents WHERE user_id='$user_id'");

$total = mysqli_fetch_assoc($count);

?>

<h2><?php echo $total['total']; ?></h2>

<p>Documents Uploaded</p>

</div>

<div class="stat-card">

<i class="fa-solid fa-file-circle-check"></i>

<?php

$reports = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM reports
WHERE user_id='$user_id'
");

$r = mysqli_fetch_assoc($reports);

?>

<h2><?php echo $total['total']; ?></h2>

<p>Reports Generated</p>

</div>

<!--<div class="stat-card">

<i class="fa-solid fa-comments"></i>

<?php

/*$chat = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM chat_history
WHERE user_id='$user_id'
");

$c = mysqli_fetch_assoc($chat);*/

?>
<h2><?php /*echo $c['total']; */?></h2>

<p>AI Chats</p>

</div>-->

<div class="stat-card">

<i class="fa-solid fa-calendar-check"></i>

<h2><?php echo date("F Y",strtotime($user['created_at'])); ?></h2>

<p>Member Since</p>

</div>

</div>


<!-- ================= RECENT ACTIVITY ================= -->

<div class="activity-card">

<h2>

<i class="fa-solid fa-clock-rotate-left"></i>

Recent Activity

</h2>

<ul>

<?php

$activity = mysqli_query($conn,"
SELECT original_name,upload_date
FROM documents
WHERE user_id='$user_id'
ORDER BY upload_date DESC
LIMIT 4
");

while($row=mysqli_fetch_assoc($activity)){
?>

<li>

<i class="fa-solid fa-upload"></i>

Uploaded <?php echo htmlspecialchars($row['original_name']); ?>

<span>

<?php echo date("d M Y",strtotime($row['upload_date'])); ?>

</span>

</li>

<?php
}
?>

</ul>



</div>

</main>

</div>

<script src="js/profile.js"></script>

</body>

</html>