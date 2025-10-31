<?php
// send-partner.php
// POST handler for partner inquiry form — sends email to info@horizonsegment.com
// Requirements: PHP 7+
// Optional: PHPMailer (composer or manual include). Fallback to native mail() with attachments.

// CONFIG
$toEmail = 'info@horizonsegment.com';
$siteName = 'Horizon Segment';

// Helper: sanitize
function s($v){ return trim(htmlspecialchars((string)$v, ENT_QUOTES)); }

// Collect + sanitize inputs
$companyName = s($_POST['companyName'] ?? '');
$companyWebsite = s($_POST['companyWebsite'] ?? '');
$inquiryType = s($_POST['inquiryType'] ?? '');
$proposalDesc = s($_POST['proposalDesc'] ?? '');
$contactFullName = s($_POST['contactFullName'] ?? '');
$contactEmail = filter_var($_POST['contactEmail'] ?? '', FILTER_VALIDATE_EMAIL) ? $_POST['contactEmail'] : '';
$uploadedFiles = [
    'companyProfile' => $_FILES['companyProfile'] ?? null,
    'incorporationCert' => $_FILES['incorporationCert'] ?? null,
];

// Basic validation
$errors = [];
if ($companyName === '') $errors[] = 'Company name is required.';
if ($companyWebsite === '') $errors[] = 'Company website is required.';
if ($inquiryType === '') $errors[] = 'Inquiry type is required.';
if ($proposalDesc === '') $errors[] = 'Proposal description is required.';
if ($contactFullName === '') $errors[] = 'Contact person name is required.';
if ($contactEmail === '') $errors[] = 'A valid contact email is required.';

// stop if errors (you can enhance to return JSON)
if (!empty($errors)) {
    http_response_code(400);
    echo '<h3>Form submission error</h3><ul>';
    foreach ($errors as $e) echo '<li>' . htmlspecialchars($e) . '</li>';
    echo '</ul>';
    exit;
}

// Build email subject & body
$subject = "Partner Inquiry: {$companyName} — {$inquiryType}";
$bodyHtml = "<h2>New Partner Inquiry</h2>"
    . "<p><strong>Company:</strong> " . nl2br(htmlspecialchars($companyName)) . "</p>"
    . "<p><strong>Website:</strong> " . nl2br(htmlspecialchars($companyWebsite)) . "</p>"
    . "<p><strong>Inquiry Type:</strong> " . nl2br(htmlspecialchars($inquiryType)) . "</p>"
    . "<p><strong>Proposal:</strong><br>" . nl2br(htmlspecialchars($proposalDesc)) . "</p>"
    . "<hr>"
    . "<p><strong>Contact Name:</strong> " . nl2br(htmlspecialchars($contactFullName)) . "</p>"
    . "<p><strong>Contact Email:</strong> " . nl2br(htmlspecialchars($contactEmail)) . "</p>";

// Prepare attachments array (will hold ['name'=>..., 'tmp'=>..., 'type'=>...])
$attachments = [];
foreach ($uploadedFiles as $key => $file) {
    if (!empty($file) && isset($file['tmp_name']) && is_uploaded_file($file['tmp_name'])) {
        // basic file checks: size and allowed mime (PDF only per form)
        $maxBytes = 6 * 1024 * 1024; // 6MB
        if ($file['size'] > $maxBytes) {
            // skip or add error
            // continue;
        }
        $attachments[] = [
            'name' => basename($file['name']),
            'tmp'  => $file['tmp_name'],
            'type' => $file['type'] ?: 'application/octet-stream'
        ];
    }
}

// TRY PHPMailer if available (recommended).
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    // Composer autoload present (PHPMailer installed via composer)
    require_once __DIR__ . '/vendor/autoload.php';
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    try {
        // Server config: using mail() by default. If you have SMTP, configure here.
        // $mail->isSMTP();
        // $mail->Host = 'smtp.example.com';
        // $mail->SMTPAuth = true;
        // $mail->Username = 'smtp-user';
        // $mail->Password = 'smtp-pass';
        // $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        // $mail->Port = 587;

        $mail->setFrom('no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'horizonsegment.com'), $siteName);
        $mail->addAddress($toEmail);
        if ($contactEmail) $mail->addReplyTo($contactEmail, $contactFullName);

        // attachments
        foreach ($attachments as $att) {
            $mail->addAttachment($att['tmp'], $att['name']);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $bodyHtml;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<p>'],' ',$bodyHtml));

        $mail->send();
        echo '<div class="alert alert-success">Inquiry sent — thank you. We will contact you shortly.</div>';
        exit;
    } catch (Exception $e) {
        // fallback to native mail below
        error_log('PHPMailer failed: ' . $mail->ErrorInfo);
    }
}

// FALLBACK: build multipart email (with attachments) using native mail()
$boundary = '==Multipart_Boundary_x' . md5(time()) . 'x';
$headers = [];
$headers[] = 'From: ' . $siteName . ' <no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'horizonsegment.com') . '>';
$headers[] = 'Reply-To: ' . ($contactEmail ?: 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'horizonsegment.com'));
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: multipart/mixed; boundary="' . $boundary . '"';

$message = "--{$boundary}\r\n"
    . "Content-Type: text/html; charset=UTF-8\r\n"
    . "Content-Transfer-Encoding: 7bit\r\n\r\n"
    . $bodyHtml . "\r\n\r\n";

foreach ($attachments as $att) {
    $fileData = file_get_contents($att['tmp']);
    $fileBase64 = chunk_split(base64_encode($fileData));
    $message .= "--{$boundary}\r\n"
        . "Content-Type: {$att['type']}; name=\"{$att['name']}\"\r\n"
        . "Content-Transfer-Encoding: base64\r\n"
        . "Content-Disposition: attachment; filename=\"{$att['name']}\"\r\n\r\n"
        . $fileBase64 . "\r\n\r\n";
}

$message .= "--{$boundary}--\r\n";

$sent = mail($toEmail, $subject, $message, implode("\r\n", $headers));

if ($sent) {
    echo '<div class="alert alert-success">Inquiry sent — thank you. We will contact you shortly.</div>';
} else {
    http_response_code(500);
    echo '<div class="alert alert-danger">Sorry — there was a problem sending the inquiry. Please try again later.</div>';
}
