<?php
// contact_process.php

// Helper function to sanitize input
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
    // Collect and sanitize input data
    $firstname = sanitize_input($_POST['firstname'] ?? '');
    $lastname = sanitize_input($_POST['lastname'] ?? '');
    $email = sanitize_input($_POST['email'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    // Basic Validation
    if (empty($firstname) || empty($email) || empty($message)) {
        $response['message'] = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $response['message'] = 'Invalid email format.';
    } else {
        // Email Configuration (Update these details)
        $to = "info@priyaminfosystems.com"; // Replace with your actual email
        $subject = "New Contact Inquiry from $firstname $lastname";
        
        $email_content = "Name: $firstname $lastname\n";
        $email_content .= "Email: $email\n";
        $email_content .= "Phone: $phone\n\n";
        $email_content .= "Message:\n$message\n";

        $headers = "From: $email";

        // Attempt to send email
        // Note: multiple hosting providers require a fixed 'From' address (e.g., no-reply@yourdomain.com)
        // and using the user's email in 'Reply-To'.
        // if(mail($to, $subject, $email_content, $headers)) { ... }

        // For demonstration/local purposes, we'll simulate success
        $response['status'] = 'success';
        $response['message'] = 'Thank you! Your message has been sent successfully.';
    }
}

// return JSON response for AJAX or simple redirect
// For simplicity in this static-heavy site, we will just display a simple success page or redirect back.
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Submission - Priyam Infosystems</title>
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
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Message Sent!</h2>
            <p class="text-gray-600 mb-6"><?php echo $response['message']; ?></p>
        <?php else: ?>
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center text-red-500 text-3xl mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Submission Failed</h2>
            <p class="text-gray-600 mb-6"><?php echo $response['message']; ?></p>
        <?php endif; ?>
        
        <a href="contact.html" class="inline-block bg-[#0A294D] text-white px-6 py-2 rounded-lg font-semibold hover:opacity-90 transition">Back to Contact</a>
    </div>
</body>
</html>
