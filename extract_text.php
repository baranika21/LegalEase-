<?php

require "vendor/autoload.php";

use Smalot\PdfParser\Parser;

function extractTextFromPDF($filePath)
{
    $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

    $text = "";

    if($extension == "pdf"){

        $parser = new Parser();

        $pdf = $parser->parseFile($filePath);

        $text = $pdf->getText();

    }
    elseif($extension == "txt"){

        $text = file_get_contents($filePath);

    }
    elseif($extension == "docx"){

        // DOCX support can be added later
        $text = "";

    }

    return $text;
}

?>