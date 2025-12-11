<?php
// career_process.php

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$response = [
    'status' => 'error',
    'message' => 'Something went wrong. Please try again later.'
];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = sanitize_input($_POST['fullname'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $position = sanitize_input($_POST['position'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    // Handle File Upload
    $uploadOk = 1;
    $target_dir = "uploads/"; // Make sure this directory exists or create it
    // Check if uploads folder exists, if not create it
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    // Simple mock upload logic
    if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == 0) {
        $target_file = $target_dir . basename($_FILES["resume"]["name"]);
        $fileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));
        
        // Check file size (limit to 5MB)
        if ($_FILES["resume"]["size"] > 5000000) {
            $response['message'] = "Sorry, your file is too large.";
            $uploadOk = 0;
        }
        
        // Allow certain file formats
        if($fileType != "pdf" && $fileType != "doc" && $fileType != "docx" ) {
             $response['message'] = "Sorry, only PDF, DOC & DOCX files are allowed.";
             $uploadOk = 0;
        }
        
        if ($uploadOk == 1) {
            if (move_uploaded_file($_FILES["resume"]["tmp_name"], $target_file)) {
                 // Success logic
                 $response['status'] = 'success';
                 $response['message'] = "Application submitted successfully! We have received your resume.";
                 // Here you would send an email with the attachment or link
            } else {
                 $response['message'] = "Sorry, there was an error uploading your file.";
            }
        }
    } else {
        $response['message'] = "Please upload a resume.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - Priyam Infosystems</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap');
    </style>
</head>
<body class="font-[Outfit] bg-gray-50 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-xl shadow-lg max-w-md w-full text-center">
        <?php if ($response['status'] == 'success'): ?>
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-500 text-3xl mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Application Sent!</h2>
            <p class="text-gray-600 mb-6"><?php echo $response['message']; ?></p>
        <?php else: ?>
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center text-red-500 text-3xl mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Application Failed</h2>
            <p class="text-gray-600 mb-6"><?php echo $response['message']; ?></p>
        <?php endif; ?>
        
        <a href="career.html" class="inline-block bg-[#0A294D] text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition">Back to Careers</a>
    </div>
</body>
</html>
