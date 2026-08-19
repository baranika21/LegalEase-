<?php

session_start();

if(!isset($_SESSION["user_id"])){
    header("Location: login.php");
    exit();
}

include "db.php";
require "groq.php";
require "fpdf/fpdf.php";

$user_id=$_SESSION["user_id"];


/*=========================
LATEST DOCUMENT
==========================*/

$sql="SELECT *
      FROM documents
      WHERE user_id='$user_id'
      ORDER BY id DESC
      LIMIT 1";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0){

    die("No document found.");

}

$document=mysqli_fetch_assoc($result);


/*=========================
AI ANALYSIS
==========================*/

$data=array(

    "document_type"=>"Unknown",

    "summary"=>"No summary available.",

    "risk_score"=>"0",

    "risk_level"=>"Unknown",

    "important_details"=>array(),

    "important_clauses"=>array(),

    "recommendations"=>array(),

    "suggested_questions"=>array()

);

if(!empty($document["document_text"])){

$prompt='

Return ONLY valid JSON.

{
"document_type":"",
"summary":"",
"risk_score":"",
"risk_level":"",
"important_details":[
{
"title":"",
"value":""
}
],
"important_clauses":[""],
"recommendations":[""],
"suggested_questions":[""]
}

Document:

'.$document["document_text"];

$response=askGroq($prompt);

$response=trim($response);

$response=preg_replace('/^```json/i','',$response);
$response=preg_replace('/^```/','',$response);
$response=preg_replace('/```$/','',$response);

$json=json_decode($response,true);

if(is_array($json)){
    $data=$json;
}

}


/*=========================
PDF
==========================*/

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont("Arial","B",18);

$pdf->Cell(0,10,"LegalEase AI Report",0,1,"C");

$pdf->Ln(5);

$pdf->SetFont("Arial","",12);

$pdf->Cell(45,8,"Document:");
$pdf->Cell(0,8,$document["original_name"],0,1);

$pdf->Cell(45,8,"Document Type:");
$pdf->Cell(0,8,$data["document_type"],0,1);

$pdf->Cell(45,8,"Uploaded:");
$pdf->Cell(0,8,$document["upload_date"],0,1);

$pdf->Cell(45,8,"Risk Score:");
$pdf->Cell(0,8,$data["risk_score"]."%",0,1);

$pdf->Cell(45,8,"Risk Level:");
$pdf->Cell(0,8,$data["risk_level"],0,1);

$pdf->Ln(8);


/*=========================
SUMMARY
==========================*/

$pdf->SetFont("Arial","B",14);
$pdf->Cell(0,8,"AI Summary",0,1);

$pdf->SetFont("Arial","",11);

$pdf->MultiCell(0,7,$data["summary"]);

$pdf->Ln(5);


/*=========================
IMPORTANT DETAILS
==========================*/

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"Important Details",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["important_details"] as $detail){

$pdf->Cell(60,7,$detail["title"],1);

$pdf->Cell(130,7,$detail["value"],1);

$pdf->Ln();

}

$pdf->Ln(8);


/*=========================
CLAUSES
==========================*/

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"Important Clauses",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["important_clauses"] as $clause){

$pdf->MultiCell(0,7,"- ".$clause);

}

$pdf->Ln(5);


/*=========================
RECOMMENDATIONS
==========================*/

$pdf->SetFont("Arial","B",14);

$pdf->Cell(0,8,"Recommendations",0,1);

$pdf->SetFont("Arial","",11);

foreach($data["recommendations"] as $rec){

$pdf->MultiCell(0,7,"- ".$rec);

}

$pdf->Output("D","LegalEase_Report.pdf");

exit();

?>