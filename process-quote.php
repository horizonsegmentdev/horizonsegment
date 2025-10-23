<?php
// Load PHPMailer files manually
require __DIR__ . '/PHPMailer/src/Exception.php';
require __DIR__ . '/PHPMailer/src/PHPMailer.php';
require __DIR__ . '/PHPMailer/src/SMTP.php';

// Use the namespace
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;



if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $product     = htmlspecialchars($_POST['product'] ?? '');
    $firstName   = htmlspecialchars($_POST['firstName'] ?? '');
    $lastName    = htmlspecialchars($_POST['lastName'] ?? '');
    $email       = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $phone       = htmlspecialchars($_POST['phone'] ?? '');
    $jobTitle    = htmlspecialchars($_POST['jobTitle'] ?? '');
    $company     = htmlspecialchars($_POST['company'] ?? '');
    $country     = htmlspecialchars($_POST['country'] ?? '');
    $comments    = htmlspecialchars($_POST['comments'] ?? '');
    $sector      = !empty($_POST['sector']) ? implode(", ", $_POST['sector']) : "Not specified";

    // Company email recipients
    $toEmail = "info@horizonsegment.com";
    $ccEmail = "tom.abiola@horizonsegment.com";

    // Prepare main email body (to company)
    $bodyToCompany = "
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .header { background:#22338b; color:#fff; padding:15px; }
        .content { margin:20px; }
        .footer { margin-top:20px; font-size:12px; color:#666; }
      </style>
    </head>
    <body>
      <div class='header'>
        <img src='https://horizonsegment.com/assets/images/logo.png' alt='Horizon Segment' style='height:50px;'>
        <h2>New Request for Quote</h2>
      </div>
      <div class='content'>
        <p><strong>Quote For:</strong> {$product}</p>
        <p><strong>Name:</strong> {$firstName} {$lastName}</p>
        <p><strong>Job Title:</strong> {$jobTitle}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>Phone:</strong> {$phone}</p>
        <p><strong>Company:</strong> {$company}</p>
        <p><strong>Country:</strong> {$country}</p>
        <p><strong>Market Sectors:</strong> {$sector}</p>
        <p><strong>Comments:</strong> {$comments}</p>
      </div>
      <div class='footer'>
        <p>This request was sent via the Horizon Segment website.</p>
      </div>
    </body>
    </html>
    ";

    // Prepare auto-response email body (to client)
    $bodyToClient = "
    <html>
    <head>
      <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; }
        .header { background:#22338b; color:#fff; padding:15px; }
        .content { margin:20px; }
        .footer { margin-top:20px; font-size:12px; color:#666; }
      </style>
    </head>
    <body>
      <div class='header'>
        <img src='https://horizonsegment.com/assets/images/logo.png' alt='Horizon Segment' style='height:50px;'>
        <h2>Thank You for Your Request</h2>
      </div>
      <div class='content'>
        <p>Dear {$firstName},</p>
        <p>Thank you for reaching out to <strong>Horizon Segment</strong>. We have received your request for a quote regarding <strong>{$product}</strong>.</p>
        <p>Our team will review your request and get back to you shortly with a tailored response.</p>
        <p>If you need urgent assistance, please call us at <a href='tel:+234XXXXXXXXXX'>+234 XXX XXX XXXX</a>.</p>
      </div>
      <div class='footer'>
        <p>Best regards,<br> Horizon Segment Team</p>
      </div>
    </body>
    </html>
    ";

    try {
        // -----------------------------
        // SEND TO COMPANY
        // -----------------------------
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = "smtp.yourmailserver.com"; // e.g. smtp.zoho.com or smtp.gmail.com
        $mail->SMTPAuth   = true;
        $mail->Username   = "info@horizonsegment.com"; // SMTP username
        $mail->Password   = "YOUR_PASSWORD";           // SMTP password
        $mail->SMTPSecure = "tls";                     // or 'ssl'
        $mail->Port       = 587;                       // TLS = 587, SSL = 465

        $mail->setFrom("info@horizonsegment.com", "Horizon Segment");
        $mail->addAddress($toEmail);
        $mail->addCC($ccEmail);
        $mail->addReplyTo($email, $firstName . " " . $lastName);

        $mail->isHTML(true);
        $mail->Subject = "New Request for Quote - Horizon Segment";
        $mail->Body    = $bodyToCompany;

        $mail->send();

        // -----------------------------
        // AUTO-RESPONDER TO CLIENT
        // -----------------------------
        $autoMail = new PHPMailer(true);
        $autoMail->isSMTP();
        $autoMail->Host       = "smtp.yourmailserver.com";
        $autoMail->SMTPAuth   = true;
        $autoMail->Username   = "info@horizonsegment.com";
        $autoMail->Password   = "YOUR_PASSWORD";
        $autoMail->SMTPSecure = "tls";
        $autoMail->Port       = 587;

        $autoMail->setFrom("info@horizonsegment.com", "Horizon Segment");
        $autoMail->addAddress($email, $firstName . " " . $lastName);

        $autoMail->isHTML(true);
        $autoMail->Subject = "We Received Your Request - Horizon Segment";
        $autoMail->Body    = $bodyToClient;

        $autoMail->send();

        // Redirect to thank you page
        header("Location: thank-you.php");
        exit;

    } catch (Exception $e) {
        echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
    }
} else {
    header("Location: request-quote.php");
    exit;
}
