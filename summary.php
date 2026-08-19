<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";
require "groq.php";

$user_id = $_SESSION['user_id'];

/* ===========================
   GET LATEST DOCUMENT
=========================== */

$sql = "SELECT *
        FROM documents
        WHERE user_id='$user_id'
        ORDER BY id DESC
        LIMIT 1";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

    $document = mysqli_fetch_assoc($result);

}else{

    $document = array(

        "original_name"=>"No Document Uploaded",
        "file_name"=>"",
        "file_type"=>"",
        "file_size"=>0,
        "status"=>"Not Available",
        "upload_date"=>date("Y-m-d H:i:s"),
        "document_text"=>""

    );

}


/* ===========================
   DEFAULT AI DATA
=========================== */

$data = array(

    "document_type"=>"Unknown",

    "summary"=>"No summary available.",

    "risk_score"=>"0",

    "risk_level"=>"Unknown",

    "important_details"=>array(),

    "important_clauses"=>array(),

    "recommendations"=>array(),

    "suggested_questions"=>array()

);


/* ===========================
   ASK GROQ
=========================== */

if(!empty($document["document_text"])){

$prompt = "

You are an AI Legal Assistant.

Analyze the following legal document.

Return ONLY valid JSON.

Do not write explanations.

JSON format:

{
  \"document_type\":\"\",
  \"summary\":\"\",
  \"risk_score\":\"\",
  \"risk_level\":\"\",
  \"important_details\":[
      {
          \"title\":\"\",
          \"value\":\"\"
      }
  ],
  \"important_clauses\":[
      \"\"
  ],
  \"recommendations\":[
      \"\"
  ],
  \"suggested_questions\":[
      \"\"
  ]
}

Rules:

1. Detect the legal document type automatically.

2. Write a short summary in simple English.

3. Give risk score between 0 and 100.

4. Risk level must be:

Low

Medium

High

5. Extract important details.

Examples:

Salary

Monthly Rent

Security Deposit

Agreement Duration

Interest Rate

Employer

Employee

Tenant

Landlord

Loan Amount

Property Address

Notice Period

Work Location

Probation

Lease Period

Contract Value

Parties

Dates

Any important information.

6. List important clauses.

7. Give useful recommendations.

8. Suggest questions a user may ask about this document.

Document:

".$document["document_text"];


/* ===========================
   CALL GROQ
=========================== */

$response = askGroq($prompt);

/* Remove markdown if Groq returns ```json ... ``` */

$response = trim($response);

$response = preg_replace('/^```json\s*/i', '', $response);
$response = preg_replace('/^```\s*/', '', $response);
$response = preg_replace('/\s*```$/', '', $response);

$json = json_decode($response, true);

if(json_last_error() === JSON_ERROR_NONE){

    $data = $json;

}else{

    echo "<pre>";
    echo "JSON ERROR: ".json_last_error_msg()."\n\n";
    echo $response;
    echo "</pre>";
    exit();

}

}

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Summary | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/summary.css">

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

<li class="active"><a href="#"><i class="fa-solid fa-file-lines"></i> Summary</a></li>

<li><a href="document.php"><i class="fa-solid fa-book-open"></i> Document Viewer</a></li>

<li><a href="chat.php"><i class="fa-solid fa-comments"></i> AI Chat</a></li>

<li><a href="compare.php"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

    </aside>

    <!-- Main -->

    <main class="content">

        <div class="topbar">

            <h1>

                AI Document Summary

            </h1>

            <div class="profile">

                <img src="images/user-avatar.png">

                <span><?php echo $_SESSION['user_name']; ?></span>

            </div>

        </div>

        <!-- Document Information -->

        <div class="document-card">

            <div class="doc-left">

                <i class="fa-solid fa-file-pdf"></i>

                <div>
<h2>

<?php echo htmlspecialchars($document['original_name']); ?>

</h2>

<p>

Uploaded :
<?php echo date("d M Y, h:i A", strtotime($document['upload_date'])); ?>

<br>

Type :
<b><?php echo htmlspecialchars($data["document_type"]); ?></b>

<br>

Status :
<span><?php echo htmlspecialchars($document['status']); ?></span>

</p>
                   
                </div>

            </div>

            <div class="doc-right">
                 <button onclick="window.location='download_report.php'">

    <i class="fa-solid fa-download"></i>

    Download Report

</button>
                
            </div>

        </div>

        <!-- AI Summary -->

        <div class="summary-card">

<h2>

<i class="fa-solid fa-robot"></i>

AI Generated Summary

</h2>

<p>

<?php

echo nl2br(htmlspecialchars($data["summary"]));

?>

</p>

</div>
        <!-- ================= DOCUMENT DETAILS ================= -->

<div class="document-meta">

    <h2>

        <i class="fa-solid fa-circle-info"></i>

        Document Details

    </h2>

    <table>

        <tr>

            <td>Original File</td>

            <td><?php echo htmlspecialchars($document['original_name']); ?></td>

        </tr>

        <tr>

            <td>Stored File</td>

            <td><?php echo htmlspecialchars($document['file_name']); ?></td>

        </tr>

        <tr>

            <td>File Type</td>

            <td><?php echo strtoupper(htmlspecialchars($document['file_type'])); ?></td>

        </tr>

        <tr>

            <td>File Size</td>

            <td><?php echo round($document['file_size']/1024,2); ?> KB</td>

        </tr>

        <tr>

            <td>Status</td>

            <td><?php echo htmlspecialchars($document['status']); ?></td>

        </tr>

    </table>

</div>

<div class="details-grid">

<?php

foreach($data["important_details"] as $detail){

?>

<div class="detail-card">

<h3>

<?php echo htmlspecialchars($detail["title"]); ?>

</h3>

<h2>

<?php echo htmlspecialchars($detail["value"]); ?>

</h2>

</div>

<?php

}

?>

</div>
<!-- ================= RISK & CONFIDENCE ================= -->

<div class="analysis-section">

    <div class="risk-card">

        <h2>

            <i class="fa-solid fa-triangle-exclamation"></i>

            AI Risk Score

        </h2>

        <div class="risk-circle">

          <?php echo htmlspecialchars($data["risk_score"]); ?>%

        </div>

        <p>

            <?php echo htmlspecialchars($data["risk_level"]); ?> Risk

        </p>

    </div>


</div>
<!-- ================= IMPORTANT CLAUSES ================= -->

<div class="clauses-section">

<h2>

<i class="fa-solid fa-scale-balanced"></i>

Important Clauses

</h2>

<?php

foreach($data["important_clauses"] as $clause){

?>

<div class="clause">

<p>

<?php echo htmlspecialchars($clause); ?>

</p>

</div>

<?php

}

?>

</div>


<!-- ================= AI RECOMMENDATIONS ================= -->

<div class="recommendation-card">

    <h2>

        <i class="fa-solid fa-lightbulb"></i>

        AI Recommendations

    </h2>

    <ul>

<?php

foreach($data["recommendations"] as $item){

?>

<li>

<?php echo htmlspecialchars($item); ?>

</li>

<?php

}

?>

</ul>

</div>

<!-- ================= AI QUESTIONS ================= -->

<div class="questions-card">

    <h2>

        <i class="fa-solid fa-comments"></i>

        Suggested Questions

    </h2>

    <div class="question-list">

<?php

foreach($data["suggested_questions"] as $question){

?>

<button>

<?php echo htmlspecialchars($question); ?>

</button>

<?php

}

?>

</div>

</div>
<!-- ================= ACTION BUTTONS ================= -->

<div class="action-section">
    

    <button class="print-btn">

        <i class="fa-solid fa-print"></i>

        Print

    </button>

    <button class="share-btn">

        <i class="fa-solid fa-share-nodes"></i>

        Share

    </button>

</div>


    </main>

</div>

<script src="js/summary.js"></script>

</body>

</html>