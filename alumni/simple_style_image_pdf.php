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
        .image-container {
            position: relative;
            width: 600px; /* Adjust image container width */
            margin: 20px auto;
        }
        .image-container img {
            display: block;
            width: 100%;
            height: auto;
        }
        .text-overlay {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            color: #fff; /* Text color */
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
            padding: 20px; /* Adjust padding as needed */
            border-radius: 5px; /* Rounded corners */
        }
        h1, p {
            color: #fff;
            background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
            padding: 10px 20px;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="image-container">
       <img src="/home/apdchedu/public_html/cis/files/certificate/AASSET_Card_Front_2.jpg" alt="Base Image">
        
        <div class="text-overlay ">
            <h1>Hello, MPDF!</h1>
            <p>This is a simple example demonstrating how to convert HTML to PDF using MPDF.</p>
        </div>
    </div>
</body>
</html>';

// Create new MPDF instance
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'utf-8', // Set charset encoding to UTF-8
    'format' => 'A4' // Set PDF format
]);

// Write HTML content to PDF
$mpdf->WriteHTML($html);

// Output PDF
$mpdf->Output();
