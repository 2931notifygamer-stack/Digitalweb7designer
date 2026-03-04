<?php
// ========================================
// DevStudio - Contact Form Handler
// ========================================

// Helper function - DEFINED FIRST
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Check for POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    exit;
}

// Email configuration
$to = "your-email@example.com"; // CHANGE THIS
$subject = "New Contact Form - DevStudio";

// Optional: Verify reCAPTCHA (uncomment if using)
/*
$recaptchaSecret = "YOUR_SECRET_KEY_HERE";
$recaptchaResponse = $_POST['g-recaptcha-response'] ?? '';

if (empty($recaptchaResponse)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please complete the reCAPTCHA verification!']);
    exit;
}

$verify = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=$recaptchaSecret&response=$recaptchaResponse");
$captchaData = json_decode($verify);

if (!$captchaData->success) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please complete the reCAPTCHA verification!']);
    exit;
}
*/

// Get and sanitize form data
$firstName = sanitize($_POST['firstName'] ?? '');
$lastName = sanitize($_POST['lastName'] ?? '');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$phone = sanitize($_POST['phone'] ?? '');
$service = sanitize($_POST['service'] ?? '');
$message = sanitize($_POST['message'] ?? '');

// Validate required fields
if (empty($firstName) || empty($lastName) || empty($email) || empty($message)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Please fill in all required fields!']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid email address!']);
    exit;
}

// Build email message (no unescaped user input)
$emailMessage = "Name: " . $firstName . " " . $lastName . "\n";
$emailMessage .= "Email: " . $email . "\n";
$emailMessage .= "Phone: " . $phone . "\n";
$emailMessage .= "Service: " . $service . "\n\n";
$emailMessage .= "Message:\n" . $message;

// Build headers safely (prevent header injection)
$headers = "From: noreply@yourwebsite.com\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

// Send email
if (mail($to, $subject, $emailMessage, $headers)) {
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Thank you! We will contact you soon.']);
} else {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Failed to send message. Please try again.']);
}
?>