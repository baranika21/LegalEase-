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
        ORDER BY id DESC
        LIMIT 1";
$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

    $document=mysqli_fetch_assoc($result);

}else{

    $document=array(

        "original_name"=>"No Document Uploaded",

        "file_name"=>"",

        "status"=>"No File"

    );

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Document Viewer | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/document.css">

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

<li class="active"><a href="#"><i class="fa-solid fa-book-open"></i> Document Viewer</a></li>

<li><a href="chat.php"><i class="fa-solid fa-comments"></i> AI Chat</a></li>

<li><a href="compare.php"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</aside>

<!-- ================= MAIN ================= -->

<main class="content">

<!-- TOPBAR -->

<div class="topbar">

<div>

<h1>Document Viewer</h1>

<p>

View your uploaded legal document with AI assistance.

</p>

</div>

<div class="profile">

<img src="images/user-avatar.png">

<span><?php echo $_SESSION['user_name']; ?></span>

</div>

</div>

<!-- DOCUMENT TITLE -->

<div class="document-info">

<i class="fa-solid fa-file-pdf"></i>

<div>

<h2>

<?php echo htmlspecialchars($document['original_name']); ?>

</h2>

<p>

Status :

<span><?php echo htmlspecialchars($document['status']); ?></span>

</p>

</div>

</div>

<!-- SPLIT SCREEN -->

<div class="viewer-container">

<!-- PDF -->

<div class="pdf-view">

<div class="pdf-header">

<h3>

<i class="fa-solid fa-file-pdf"></i>

Uploaded Document

</h3>

<div class="pdf-tools">

<button id="zoomOut">

<i class="fa-solid fa-magnifying-glass-minus"></i>

</button>

<button id="zoomIn">

<i class="fa-solid fa-magnifying-glass-plus"></i>

</button>

<button id="fullscreen">

<i class="fa-solid fa-expand"></i>

</button>

<a

href="uploads/<?php echo $document['file_name']; ?>"

download

class="download-pdf">

<i class="fa-solid fa-download"></i>

</a>

</div>

</div>

<div class="page-info">

<i class="fa-solid fa-file-lines"></i>

Viewing:

<b>

<?php echo htmlspecialchars($document['original_name']); ?>

</b>

</div>
<!-- ================= SEARCH BAR ================= -->

<!-- ================= SEARCH INFO ================= -->

<div class="search-note">

    <i class="fa-solid fa-circle-info"></i>

    <span>
        Press <b>Ctrl + F</b> to search for any word or clause inside the document.
    </span>

</div>

<div class="pdf-box" style="overflow:auto;">

<?php

if($document['file_name']!=""){

?>

<iframe

src="uploads/<?php echo $document['file_name']; ?>"

width="100%"

height="700">

</iframe>

<?php

}else{

?>

<div class="empty">

<i class="fa-solid fa-file-circle-xmark"></i>

<h2>No Document Found</h2>

<p>

Upload a document to view it here.

</p>

</div>

<?php

}

?>

</div>

</div>

<!-- AI PANEL -->

<div class="ai-panel">

<h3>

🤖 AI Assistant

</h3>
<div class="analysis-status">

<div class="status-dot"></div>

AI Analysis Completed

</div>

<div class="ai-card">

<h4>

<i class="fa-solid fa-robot"></i>

AI Summary

</h4>

<p>

This document has already been analyzed successfully.

To view the complete AI-generated summary, extracted key information, risk analysis, and important clauses, open the Summary page.

</p>

<div class="summary-buttons">

<a href="summary.php" class="analyze-btn">

<i class="fa-solid fa-file-lines"></i>

Open Summary

</a>

</div>

</div>




<!-- ================= AI CHAT ================= -->
<div class="chat-card">

<h4>

<i class="fa-solid fa-comments"></i>

AI Chat

</h4>

<p>

Ask questions about this document using the AI Assistant.

</p>

<a href="chat.php" class="analyze-btn">

Open AI Chat

</a>

</div>

<!-- Suggested Questions -->


</div>

</div>

</div>

</main>

</div>

<script src="js/document.js"></script>

</body>

</html>