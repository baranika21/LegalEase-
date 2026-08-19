<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Upload Document | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/upload.css">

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

<li class="active"><a href="#"><i class="fa-solid fa-cloud-arrow-up"></i> Upload</a></li>

<li><a href="summary.php"><i class="fa-solid fa-file-lines"></i> Summary</a></li>

<li><a href="document.php"><i class="fa-solid fa-book-open"></i> Document Viewer</a></li>

<li><a href="chat.php"><i class="fa-solid fa-comments"></i> AI Chat</a></li>

<li><a href="compare.php"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

    </aside>

    <!-- Main Content -->

    <main class="content">

        <div class="topbar">

            <h1>

                Upload Legal Document

            </h1>

            <div class="profile">

                <img src="images/user-avatar.png">

                <span><?php echo $_SESSION['user_name']; ?></span>

            </div>

        </div>
        <?php

if(isset($_GET['success']))
{
    echo '
    <div class="success">
        <i class="fa-solid fa-circle-check"></i>
        Document uploaded successfully! AI is ready to analyze it.
    </div>
    ';
}

if(isset($_GET['error']))
{
    echo '
    <div class="error">
        <i class="fa-solid fa-circle-xmark"></i>
        Only PDF, DOCX and TXT files are allowed.
    </div>
    ';
}

?>

        <!-- Upload Card -->

        <div class="upload-card">

            <div class="left">

                <h2>

                    AI Document Analyzer

                </h2>

                <p>

                    Upload your legal agreement and let AI summarize,
                    detect risky clauses and answer your questions.

                </p>

                <form action="upload_process.php" method="POST" enctype="multipart/form-data">

                    <div class="drop-area">

                        <i class="fa-solid fa-cloud-arrow-up"></i>

                        <h3>

                            Drag & Drop Your File Here

                        </h3>

                        <p>

                            or

                        </p>

                        <label for="file">

                            Browse Files

                        </label>

                        <input
type="file"
id="file"
name="document"
accept=".pdf,.docx,.txt"
required>

<!-- File Preview -->

<div class="file-preview" id="filePreview">

    <div class="file-left">

        <i class="fa-solid fa-file-lines"></i>

        <div>

            <h4 id="fileName">

                No file selected

            </h4>

            <p id="fileSize">

                0 KB

            </p>

        </div>

    </div>

    <button type="button" id="removeFile">

        <i class="fa-solid fa-trash"></i>

    </button>

</div>

<!-- Progress -->

<div class="progress-area">

    <div class="progress-bar" id="progressBar"></div>

</div>

<button
type="submit"
name="upload"
class="analyze-btn">

    <i class="fa-solid fa-wand-magic-sparkles"></i>

    Analyze Document

</button>
<p class="upload-note">

<i class="fa-solid fa-shield-halved"></i>

Files are securely uploaded and processed using AI.

</p>
                        <small>

                            Supported :
                            PDF • DOCX • TXT

                        </small>

                    </div>

                </form>
                <!-- ================= AI OPTIONS ================= -->

<div class="options">

    <h3>

        <i class="fa-solid fa-sliders"></i>

        AI Analysis Options

    </h3>

    <div class="option-grid">

        <label>

            <input type="checkbox" checked>

            Generate AI Summary

        </label>

        <label>

            <input type="checkbox" checked>

            Highlight Risk Clauses

        </label>

        <label>

            <input type="checkbox" checked>

            Enable AI Chat

        </label>

        <label>

            <input type="checkbox">

            Translate Summary

        </label>

        <label>

            <input type="checkbox">

            Download PDF Report

        </label>

    </div>

</div>

<!-- ================= INFO CARDS ================= -->

<div class="info-grid">

    <div class="info-card">

        <i class="fa-solid fa-lock"></i>

        <h4>Secure Upload</h4>

        <p>

            Your files are encrypted and protected.

        </p>

    </div>

    <div class="info-card">

        <i class="fa-solid fa-clock"></i>

        <h4>Fast Processing</h4>

        <p>

            Average AI analysis time is under 30 seconds.

        </p>

    </div>

    <div class="info-card">

        <i class="fa-solid fa-file-shield"></i>

        <h4>Supported Files</h4>

        <p>

            PDF • DOCX • TXT

        </p>

    </div>

</div>

            </div>

            <div class="right">

                <img src="images/upload-ai.png">

            </div>

        </div>

    </main>

</div>

<script src="js/upload.js"></script>

</body>

</html>