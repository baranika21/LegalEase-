<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$user_id=$_SESSION['user_id'];

$sql="
SELECT *
FROM documents
WHERE user_id='$user_id'
ORDER BY upload_date DESC
LIMIT 1
";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $document = mysqli_fetch_assoc($result);

    $documentText = $document["document_text"];

}else{

    $document = array(

        "original_name" => "No Document Uploaded",
        "status" => "No File",
        "document_text" => ""

    );

    $documentText = "";

}


?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>AI Chat | LegalEase</title>

<link rel="preconnect" href="https://fonts.googleapis.com">

<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<link rel="stylesheet" href="css/chat.css">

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

<li class="active"><a href="#"><i class="fa-solid fa-comments"></i> AI Chat</a></li>

<li><a href="compare.php"><i class="fa-solid fa-code-compare"></i> Compare</a></li>

<li><a href="reports.php"><i class="fa-solid fa-download"></i> Reports</a></li>

<li><a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a></li>

<li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>

</ul>

</aside>

<!-- ================= MAIN ================= -->

<main class="content">

<div class="topbar">

<div>

<h1>AI Legal Assistant</h1>

<p>

Ask questions about your uploaded legal document.

</p>

</div>

<div class="profile">

<?php

$sql="SELECT full_name,profile_image
FROM users
WHERE id='$user_id'";

$result=mysqli_query($conn,$sql);

$user=mysqli_fetch_assoc($result);

?>
<img src="images/<?php echo htmlspecialchars($user['profile_image']); ?>">

<span><?php echo htmlspecialchars($user['full_name']); ?></span>

</div>

</div>

<!-- ================= DOCUMENT CARD ================= -->

<div class="document-card">

<div class="doc-left">

<i class="fa-solid fa-file-pdf"></i>

<div>

<h2>

<?php echo htmlspecialchars($document['original_name']); ?>

</h2>

<p>

Status :

<span class="status">

<?php echo htmlspecialchars($document['status']); ?>

</span>

</p>

</div>

</div>

<div class="ai-ready">

<i class="fa-solid fa-circle-check"></i>

AI Ready

</div>

</div>

<div class="chat-stats">

<div class="chat-stat">

<h3>Questions Asked</h3>

<h2 id="questionCount">0</h2>

</div>

<div class="chat-stat">

<h3>AI Responses</h3>

<h2 id="responseCount">0</h2>

</div>

<div class="chat-stat">

<h3>Status</h3>

<h2 style="color:#16A34A;">Ready</h2>

</div>

</div>

<!-- ================= CHAT AREA ================= -->

<div class="chat-container">

<div class="chat-header">

<div>

<h2>

🤖 AI Conversation

</h2>

<p class="ai-status">

<span class="online-dot"></span>

AI Assistant Online

</p>

</div>

<div class="chat-actions">

<button id="newChat">

<i class="fa-solid fa-plus"></i>

New Chat

</button>

<button id="downloadChat">

<i class="fa-solid fa-download"></i>

Download

</button>

<button id="clearChat">

<i class="fa-solid fa-trash"></i>

Clear

</button>

</div>

</div>

<div class="chat-messages" id="chatMessages">

<div class="message bot">

<div class="avatar">🤖</div>

<div class="bubble">

<p>

Hello 👋<br><br>

I'm your AI Legal Assistant.

Ask me anything about your uploaded legal document.

</p>

<span><?php echo date("h:i A"); ?></span>

</div>

</div>

</div>
<!-- ================= SUGGESTIONS ================= -->

<div class="suggestions">

<button>Summarize this document</button>

<button>What are the important clauses?</button>

<button>What are the risks?</button>

<button>What should I be careful about?</button>

<button>What important dates are mentioned?</button>

</div>

<div class="chat-input-area">

<input

type="text"

id="userInput"

placeholder="Ask anything about this legal document...">

<button id="sendBtn">

<i class="fa-solid fa-paper-plane"></i>

Send

</button>

</div>

</div>

</main>

</div>
<script>

const documentText = <?php echo json_encode($documentText); ?>;

</script>

<script src="js/chat.js"></script>

</body>

</html>