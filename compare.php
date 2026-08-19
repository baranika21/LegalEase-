<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user_id = $_SESSION['user_id'];
$user_sql="SELECT full_name,profile_image
FROM users
WHERE id='$user_id'";

$user_result=mysqli_query($conn,$user_sql);

$user=mysqli_fetch_assoc($user_result);

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Compare Documents | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/compare.css">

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

<li class="active"><a href="#"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</aside>

<!-- ================= CONTENT ================= -->

<main class="content">

<div class="topbar">

<div>

<h1>

Compare Legal Documents

</h1>

<p>

Upload two versions of a legal document and compare them using AI.

</p>

</div>

<div class="profile">

<img src="images/<?php
echo !empty($user['profile_image'])
? htmlspecialchars($user['profile_image'])
: 'user-avatar.png';
?>">

<span><?php echo htmlspecialchars($user['full_name']); ?></span>
</div>

</div>

<!-- Upload Section -->

<div class="compare-upload">

<div class="upload-box">

<i class="fa-solid fa-file-pdf"></i>

<h3>Old Contract</h3>
<input type="file" id="oldFile" name="oldFile">

</div>

<div class="upload-box">

<i class="fa-solid fa-file-pdf"></i>

<h3>New Contract</h3>
<input type="file" id="newFile" name="newFile">

</div>

</div>

<button id="compareBtn" class="compare-btn">

<i class="fa-solid fa-code-compare"></i>

Compare Documents

</button>

<!-- ================= RESULTS ================= -->

<div id="resultArea" class="result-area">

<h2>

<i class="fa-solid fa-robot"></i>

AI Comparison Result

</h2>

<div class="summary-card">

<p id="summaryText">

The AI comparison summary will appear here.

</p>

</div>

<div class="comparison-grid" id="comparisonGrid">

<!-- Filled by AI -->

</div>
<div class="similarity-card">

<h3>

Similarity Score

</h3>

<div class="progress">

<div class="progress-fill" id="progressFill">

0%

</div>

</div>

</div>

<!-- ================= COMPARISON STATISTICS ================= -->

<div class="stats-grid">

<div class="stat-card">

<h3>Total Changes</h3>

<h2 id="changesCount">0</h2>

</div>

<div class="stat-card">

<h3>Added Clauses</h3>

<h2 id="addedCount">0</h2>

</div>

<div class="stat-card">

<h3>Removed Clauses</h3>

<h2 id="removedCount">0</h2>

</div>

<div class="stat-card">

<h3>Modified Clauses</h3>

<h2 id="modifiedCount">0</h2>

</div>

</div>

<!-- ================= SIDE BY SIDE TABLE ================= -->
<div class="comparison-table">

<h2>

<i class="fa-solid fa-table"></i>

Clause Comparison

</h2>

<table>

<thead>

<tr>

<th>Clause</th>

<th>Old</th>

<th>New</th>

</tr>

</thead>

<tbody id="comparisonTable">

</tbody>

</table>

</div>

<!-- ================= ACTION BUTTONS ================= -->

<div class="action-buttons">

<button id="downloadReport">

<i class="fa-solid fa-download"></i>

Download Report

</button>

<button id="printReport">

<i class="fa-solid fa-print"></i>

Print

</button>

<button id="resetCompare">

<i class="fa-solid fa-rotate-left"></i>

Reset

</button>

</div>
<!-- ================= AI RECOMMENDATIONS ================= -->

<div class="recommendation-card">

<h2>

<i class="fa-solid fa-lightbulb"></i>

AI Recommendations

</h2>

<ul id="recommendationList">

</ul>

</div>

<!-- ================= RISK ANALYSIS ================= -->
<div class="risk-analysis">

<h2>

<i class="fa-solid fa-shield-halved"></i>

Risk Analysis

</h2>

<div class="risk-grid" id="riskGrid">

</div>

</div>


</div> <!-- End resultArea -->

</main>

</div>

<script src="js/compare.js"></script>

</body>

</html>