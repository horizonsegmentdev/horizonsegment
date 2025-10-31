<?php
// send-quote.php
// Handles RFQ form submissions and sends details to sales@horizonsegment.com

// --- Configuration ---
$to = "sales@horizonsegment.com";
$subjectPrefix = "RFQ Request — ";
$fromDomain = $_SERVER['SERVER_NAME'] ?? "horizonsegment.com";
$fromEmail = "no-reply@" . $fromDomain;
$siteName = "Horizon Segment";

// --- Sanitize helper ---
function clean($v) {
  return htmlspecialchars(trim((string)$v), ENT_QUOTES);
}

// --- Collect form data ---
$product   = clean($_POST['product'] ?? '');
$number    = clean($_POST['number'] ?? '');
$firstName = clean($_POST['firstName'] ?? '');
$lastName  = clean($_POST['lastName'] ?? '');
$email     = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) ? $_POST['email'] : '';
$phone     = clean($_POST['phone'] ?? '');
$jobTitle  = clean($_POST['jobTitle'] ?? '');
$company   = clean($_POST['company'] ?? '');
$country   = clean($_POST['country'] ?? '');
$sector    = clean($_POST['sector'] ?? '');
$comments  = clean($_POST['comments'] ?? '');
$consent   = isset($_POST['consent']) ? 'Yes' : 'No';

// --- Basic validation ---
if (!$email || !$firstName || !$lastName || !$phone || !$company) {
  http_response_code(400);
  echo "<p style='color:red;'>Please fill in all required fields.</p>";
  exit;
}

// --- Build email ---
$subject = $subjectPrefix . ($product ?: 'General Request');
$body = "
<h2>New Request for Quote Submission</h2>
<table border='1' cellpadding='6' cellspacing='0' style='border-collapse:collapse;'>
  <tr><td><strong>Product:</strong></td><td>{$product}</td></tr>
  <tr><td><strong>Quantity:</strong></td><td>{$number}</td></tr>
  <tr><td><strong>First Name:</strong></td><td>{$firstName}</td></tr>
  <tr><td><strong>Last Name:</strong></td><td>{$lastName}</td></tr>
  <tr><td><strong>Email:</strong></td><td>{$email}</td></tr>
  <tr><td><strong>Phone:</strong></td><td>{$phone}</td></tr>
  <tr><td><strong>Job Title:</strong></td><td>{$jobTitle}</td></tr>
  <tr><td><strong>Company:</strong></td><td>{$company}</td></tr>
  <tr><td><strong>Country:</strong></td><td>{$country}</td></tr>
  <tr><td><strong>Market Sector:</strong></td><td>{$sector}</td></tr>
  <tr><td><strong>Consent Given:</strong></td><td>{$consent}</td></tr>
</table>
<p><strong>Additional Comments:</strong><br>" . nl2br($comments) . "</p>
<hr>
<p style='font-size:12px;color:#777;'>This message was sent via the Horizon Segment RFQ form.</p>
";

// --- Headers ---
$headers  = "From: {$siteName} <{$fromEmail}>\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";

// --- Send ---
if (mail($to, $subject, $body, $headers)) {
  echo "<div style='text-align:center;padding:20px;color:green;font-weight:600;'>Thank you, your request has been sent successfully! Our sales team will contact you soon.</div>";
} else {
  http_response_code(500);
  echo "<div style='text-align:center;padding:20px;color:red;'>Sorry, there was an issue sending your request. Please try again later.</div>";
}
?>
