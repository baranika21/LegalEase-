<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM documents
        WHERE user_id='$user_id'
        ORDER BY upload_date DESC";

$result = mysqli_query($conn,$sql);

$totalDocuments = mysqli_num_rows($result);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reports | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/reports.css">

</head>

<body>

<div class="container">

<!-- ================= SIDEBAR ================= -->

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

<li class="active"><a href="#"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</aside>

<!-- ================= CONTENT ================= -->

<main class="content">

<div class="topbar">

<div>

<h1>Analysis Reports</h1>

<p>

View all analyzed legal documents and download reports.

</p>

</div>

<div class="profile">

<img src="images/user-avatar.png">

<span><?php echo $_SESSION['user_name']; ?></span>

</div>

</div>

<!-- ================= STATISTICS ================= -->

<div class="stats-grid">

<div class="stat-card">

<i class="fa-solid fa-file-lines"></i>

<h2><?php echo $totalDocuments; ?></h2>

<p>Total Documents</p>

</div>

<div class="stat-card">

<i class="fa-solid fa-file-circle-check"></i>

<h2><?php echo $totalDocuments; ?></h2>

<p>Reports Generated</p>

</div>

</div>

<!-- ================= SEARCH ================= -->

<div class="search-bar">

<input

type="text"

placeholder="Search reports...">

<button>

<i class="fa-solid fa-magnifying-glass"></i>

</button>

</div>
<!-- ================= FILTERS ================= -->

<div class="filters">

<button class="active-filter">

All Reports

</button>

<button>

Completed

</button>

<button>

Pending

</button>
</div>
<!-- ================= PRINT ================= -->

<div class="export-card">

<h2>

<i class="fa-solid fa-print"></i>

Print Reports

</h2>

<div class="export-buttons">

<button onclick="window.print()">

<i class="fa-solid fa-print"></i>

Print Report

</button>

</div>

</div>

<!-- ================= TABLE ================= -->

<div class="report-table">

<table>

<thead>

<tr>

<th>Document</th>

<th>Upload Date</th>

<th>Status</th>

<th>View</th>

<th>Download</th>

</tr>

</thead>

<tbody>

<?php

mysqli_data_seek($result,0);

while($row=mysqli_fetch_assoc($result)){

?>

<tr>

<td>

<?php echo htmlspecialchars($row['original_name']); ?>

</td>

<td>

<?php echo date("d M Y",strtotime($row['upload_date'])); ?>

</td>

<td>

<span class="status">

<?php echo htmlspecialchars($row['status']); ?>

</span>

</td>

<td>

<a

href="summary.php"

class="view-btn">

View

</a>

</td>

<td>

<a

href="uploads/<?php echo $row['file_name']; ?>"

download

class="download-btn">

Download

</a>

</td>

</tr>

<?php

}

?>

</tbody>

</table>

</div>

</main>

</div>

<script src="js/reports.js"></script>

</body>

</html>