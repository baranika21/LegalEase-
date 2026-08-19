<?php

session_start();

require("fpdf/fpdf.php");

if(!isset($_SESSION["compare_report"])){

    die("No comparison report available.");

}

$data=$_SESSION["compare_report"];

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont("Arial","B",18);

$pdf->Cell(190,10,"LegalEase AI Comparison Report",0,1,"C");

$pdf->Ln(5);

$pdf->SetFont("Arial","",12);

$pdf->MultiCell(0,8,"Summary:");

$pdf->MultiCell(0,8,$data["summary"]);

$pdf->Ln(5);

$pdf->Cell(0,8,"Similarity : ".$data["similarity"]."%",0,1);

$pdf->Cell(0,8,"Total Changes : ".$data["changes"],0,1);

$pdf->Cell(0,8,"Added Clauses : ".$data["added"],0,1);

$pdf->Cell(0,8,"Removed Clauses : ".$data["removed"],0,1);

$pdf->Cell(0,8,"Modified Clauses : ".$data["modified"],0,1);

$pdf->Ln(10);

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"Clause Comparison",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["comparison"] as $row){

    $pdf->SetFont("Arial","B",11);

    $pdf->MultiCell(0,7,"Clause : ".$row["clause"]);

    $pdf->SetFont("Arial","",11);

    $pdf->MultiCell(0,7,"Old : ".$row["old"]);

    $pdf->MultiCell(0,7,"New : ".$row["new"]);

    $pdf->Ln(3);

}

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"AI Recommendations",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["recommendations"] as $item){

    $pdf->MultiCell(0,7,"- ".$item);

}

$pdf->Ln(5);

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"Risk Analysis",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["risks"] as $risk){

    $pdf->MultiCell(0,7,$risk["level"]." : ".$risk["description"]);

}

$pdf->Output("D","Comparison_Report.pdf");

?>