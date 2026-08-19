<?php

session_start();

header("Content-Type: application/json");

if(!isset($_SESSION['user_id'])){

    echo json_encode([
        "success"=>false,
        "message"=>"Please login."
    ]);

    exit();

}

require "groq.php";
require "extract_text.php";   // reuse your PDF extraction file

if(
    !isset($_FILES["oldFile"]) ||
    !isset($_FILES["newFile"])
){

    echo json_encode([
        "success"=>false,
        "message"=>"Please upload both documents."
    ]);

    exit();

}

if(
    $_FILES["oldFile"]["error"] != 0 ||
    $_FILES["newFile"]["error"] != 0
){

    echo json_encode([
        "success"=>false,
        "message"=>"File upload failed."
    ]);

    exit();

}

/*==============================
UPLOAD FILES
==============================*/

$oldName = "uploads/temp_old_" . time() . "." .
pathinfo($_FILES["oldFile"]["name"], PATHINFO_EXTENSION);

$newName = "uploads/temp_new_" . time() . "." .
pathinfo($_FILES["newFile"]["name"], PATHINFO_EXTENSION);

if(
    !move_uploaded_file($_FILES["oldFile"]["tmp_name"], $oldName) ||
    !move_uploaded_file($_FILES["newFile"]["tmp_name"], $newName)
){

    echo json_encode([
        "success"=>false,
        "message"=>"Unable to save uploaded files."
    ]);

    exit();

}

$oldText = extractTextFromPDF($oldName);
$newText = extractTextFromPDF($newName);

/* Delete temporary files */

if(file_exists($oldName)){
    unlink($oldName);
}

if(file_exists($newName)){
    unlink($newName);
}

if(trim($oldText)=="" || trim($newText)==""){

    echo json_encode([
        "success"=>false,
        "message"=>"Unable to read one or both PDFs."
    ]);

    exit();

}


/*==============================
PROMPT
==============================*/

$prompt = "

You are an AI Legal Assistant.

Compare these two legal documents.

Return ONLY valid JSON.

Do not write markdown.

Return exactly this format:

{

\"summary\":\"\",

\"similarity\":0,

\"changes\":0,

\"added\":0,

\"removed\":0,

\"modified\":0,

\"comparison\":[

{

\"clause\":\"\",

\"old\":\"\",

\"new\":\"\"

}

],

\"recommendations\":[

\"\",

\"\",

\"\"

],

\"risks\":[

{

\"level\":\"Low\",

\"description\":\"\"

}

]

}

OLD DOCUMENT:

".$oldText."

NEW DOCUMENT:

".$newText;





/*==============================
CALL GROQ
==============================*/

$response = askGroq($prompt);

$json = json_decode($response,true);

if(is_array($json)){

    $_SESSION["compare_report"]=$json;

    echo json_encode([

        "success"=>true,

        "data"=>$json

    ]);

}else{

    echo json_encode([

        "success"=>false,

        "message"=>"Invalid AI response.",

        "raw"=>$response

    ]);

}

?>