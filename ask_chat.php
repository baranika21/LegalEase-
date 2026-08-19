<?php

session_start();

require "groq.php";

header("Content-Type: application/json");

if(!isset($_POST["question"]) || !isset($_POST["document"])){

    echo json_encode([
        "answer"=>"Invalid request."
    ]);

    exit();

}

$question=$_POST["question"];

$document=$_POST["document"];

$prompt="

You are an AI Legal Assistant.

Answer ONLY using the uploaded legal document.

If the answer is not available inside the document,
say:

'This information is not mentioned in the uploaded document.'

Document:

".$document."

Question:

".$question;

$answer=askGroq($prompt);

echo json_encode([

    "answer"=>$answer

]);

?>