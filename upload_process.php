<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include "db.php";
require "extract_text.php";

if (isset($_POST['upload'])) {

    $file = $_FILES['document'];

    $originalName = $file['name'];
    $tmpName = $file['tmp_name'];
    $fileSize = $file['size'];
    $fileError = $file['error'];

    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $allowed = array("pdf", "docx", "txt");

    // Check upload error
    if ($fileError != 0) {
        header("Location: upload.php?error=1");
        exit();
    }

    // Check file type
    if (!in_array($extension, $allowed)) {
        header("Location: upload.php?error=2");
        exit();
    }

    // Generate unique file name
    $newName = time() . "_" . rand(1000, 9999) . "." . $extension;

    $destination = "uploads/" . $newName;

    // Move uploaded file
    if (move_uploaded_file($tmpName, $destination)) {

        $documentText = extractTextFromPDF($destination);
        // Escape extracted text
        $documentText = mysqli_real_escape_string($conn, $documentText);

        $user_id = $_SESSION['user_id'];

        $sql = "INSERT INTO documents
        (user_id,file_name,original_name,file_type,file_size,document_text)
        VALUES
        (
        '$user_id',
        '$newName',
        '$originalName',
        '$extension',
        '$fileSize',
        '$documentText'
        )";

        if (mysqli_query($conn, $sql)) {

            header("Location: summary.php");
            exit();

        } else {

            header("Location: upload.php?error=3");
            exit();

        }

    } else {

        header("Location: upload.php?error=4");
        exit();

    }

} else {

    header("Location: upload.php");
    exit();

}
?>