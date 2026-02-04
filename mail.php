<?php
// TTM Group Contact Form Mail Handler
// Configured for info@ttm-group.co.za

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set headers to prevent caching
header('Cache-Control: no-cache, must-revalidate');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Content-type: application/json');

// Log function for debugging
function logError($message) {
    error_log("TTM Contact Form Error: " . $message);
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    logError("Invalid request method: " . $_SERVER['REQUEST_METHOD']);
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Get form data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$company = isset($_POST['company']) ? trim($_POST['company']) : '';
$option = isset($_POST['option']) ? trim($_POST['option']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Log received data for debugging
logError("Received form data - Name: $name, Email: $email, Company: $company, Option: $option");

// Validate required fields
if (empty($name) || empty($email) || empty($company) || empty($option) || empty($message)) {
    logError("Missing required fields");
    echo json_encode(['success' => false, 'message' => 'Please fill in all required fields.']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    logError("Invalid email format: $email");
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
$company = htmlspecialchars($company, ENT_QUOTES, 'UTF-8');
$option = htmlspecialchars($option, ENT_QUOTES, 'UTF-8');
$message = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

// Email configuration
$to = 'info@ttm-group.co.za';
$subject = 'TTM Group Contact Form - ' . $option;

// Build email content
$emailContent = "
New contact form submission from TTM Group website:

Name: {$name}
Email: {$email}
Company/Organization: {$company}
Inquiry Type: {$option}

Message:
{$message}

---
This email was sent from the TTM Group contact form.
";

// Email headers
$headers = array(
    'From: TTM Group Contact Form <noreply@ttm-group.co.za>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'X-Mailer: PHP/' . phpversion(),
    'Content-Type: text/plain; charset=UTF-8',
    'MIME-Version: 1.0'
);

// For local development, save to file instead of sending email
$isLocalhost = in_array($_SERVER['HTTP_HOST'], ['localhost', '127.0.0.1']) || 
               strpos($_SERVER['HTTP_HOST'], 'localhost') !== false;

if ($isLocalhost) {
    // Save to file for local testing
    $logFile = 'contact_form_log.txt';
    $logEntry = date('Y-m-d H:i:s') . " - " . $emailContent . "\n\n";
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    
    logError("Local development mode - saved to $logFile");
    echo json_encode([
        'success' => true, 
        'message' => 'Thank you for your message! (Local test - saved to log file) We will get back to you soon regarding your ' . strtolower($option) . ' inquiry.'
    ]);
} else {
    // Try to send actual email
    $mailSent = mail($to, $subject, $emailContent, implode("\r\n", $headers));
    
    if ($mailSent) {
        logError("Email sent successfully");
        echo json_encode([
            'success' => true, 
            'message' => 'Thank you for your message! We will get back to you soon regarding your ' . strtolower($option) . ' inquiry.'
        ]);
    } else {
        logError("Failed to send email");
        echo json_encode([
            'success' => false, 
            'message' => 'Sorry, there was an error sending your message. Please try again or contact us directly at info@ttm-group.co.za'
        ]);
    }
}
?>
