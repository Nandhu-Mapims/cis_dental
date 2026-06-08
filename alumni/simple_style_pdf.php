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
            width: 200px;
            height: 200px;
            margin: 20px auto;
        }
        .image-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .overlay-image {
            position: absolute;
            top: -40%;
            left: 80%;
            transform: translate(40%,-140%);
            width: 40px; /* Adjust the size of the overlay image */
            height: auto;
            z-index: 1; /* Ensure the overlay image is above the base image */
        }
    </style>
</head>
<body>
    <h1>Hello, MPDF!</h1>
    <p>This is a simple example demonstrating how to convert HTML to PDF using MPDF.</p>
    <div class="image-container">
        <img src="/home/apdchedu/public_html/cis/files/certificate/AASSET_Card_Front_2.jpg" alt="Base Image">
        <img src="/home/apdchedu/public_html/cis/files/student_idcard/1920021.png" alt="Overlay Image" class="overlay-image">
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
