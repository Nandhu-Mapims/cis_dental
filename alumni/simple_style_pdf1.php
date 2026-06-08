<?php

// Include MPDF library
include_once '/home/apdchedu/public_html/cis/assets/mpdf/vendor/autoload.php';

// HTML content with CSS and an image
$html = '
<!DOCTYPE html>
<html>
<head>
    <title>PDF Content</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
        }
        h1 {
            color: #007bff;
        }
        p {
            color: #333;
        }
        .image-container {
            position: relative;
            width: 1063px;
            height: 685px;
            margin: 20px auto;
        }
        .image-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            bottom:-35%;
        }
        .overlay-image {
            position: absolute;
            top:0px;
            
            transform: translate(40%, -110%); /* Adjust these values */
            width: 130px; /* Adjust the size of the overlay image */
            height: 150px;
            z-index: 1; /* Ensure the overlay image is above the base image */
        }
    </style>
</head>
<body>
    <h1>Hello, MPDF!</h1>
    <p>This is a simple example demonstrating how to convert HTML to PDF using MPDF.</p>
    <div class="image-container">
        <img src="/home/apdchedu/public_html/cis/files/certificate/AASSET _id_Card Template_back.JPG" height="685" width="1063" alt="Base Image">
        <img src="/home/apdchedu/public_html/cis/files/student_idcard/1920021.png" alt="Overlay Image" class="overlay-image">
    </div>
</body>
</html>';

echo $html;

// Create new MPDF instance
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8', // Set charset encoding to UTF-8
    'format' => 'A4' // Set PDF format
]);

// Write HTML content to PDF
$mpdf->WriteHTML($html);

// Output PDF
$mpdf->Output();
