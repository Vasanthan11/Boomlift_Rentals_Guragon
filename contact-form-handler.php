<?php
// contact-form-handler.php

// If someone opens this file directly without POST, send them back
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: contact.html');
    exit;
}

// Helper: safely read a POST field
function field($name) {
    return trim($_POST[$name] ?? '');
}

$fullName       = field('full_name');
$email          = field('email');
$contactNumber  = field('contact_number');
$areaLocation   = field('area_location');
$equipment      = field('equipment');
$message        = field('message');

$errors = [];

// Basic validation
if ($fullName === '') {
    $errors[] = 'Please enter your full name.';
}

if ($email === '') {
    $errors[] = 'Please enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

if ($contactNumber === '') {
    $errors[] = 'Please enter your contact number.';
}

if ($areaLocation === '') {
    $errors[] = 'Please enter your area / location.';
}

if ($equipment === '') {
    $errors[] = 'Please select the equipment you need.';
}

// If no errors, try to send email
$mailSent = false;

if (empty($errors)) {
    // TODO: change this to your real email address
    $to = 'info@boomliftrentalsgurgaon.com';

    $subject = 'New enquiry from BoomLift Rentals Gurgaon website';

    $bodyLines = [
        "You have received a new enquiry from the website contact form.",
        "",
        "Name:           " . $fullName,
        "Email:          " . $email,
        "Contact Number: " . $contactNumber,
        "Area/Location:  " . $areaLocation,
        "Equipment:      " . $equipment,
        "",
        "Additional Requirements:",
        $message ?: '(none provided)',
        "",
        "Sent on: " . date('Y-m-d H:i:s')
    ];

    $body = implode("\r\n", $bodyLines);

    // Change no-reply@... to a domain that exists on your server
    $headers  = "From: BoomLift Website <no-reply@boomliftrentalsgurgaon.com>\r\n";
    $headers .= "Reply-To: " . $email . "\r\n";
    $headers .= "Content-Type: text/plain; charset=utf-8\r\n";

    // @ suppresses warning if mail is not configured; remove @ while debugging
    $mailSent = @mail($to, $subject, $body, $headers);
}

// Helper to escape output safely
function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Enquiry – BoomLift Rentals Gurgaon</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    :root {
      --bl-red: #8E1616;
      --bl-black: #000000;
      --bl-gold: #E8C999;
      --bl-cream: #F8EEDF;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      background: radial-gradient(circle at top left, #E8C999 0, #F8EEDF 40%, #000000 120%);
      color: #241a15;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1.5rem;
    }

    .result-card {
      width: 100%;
      max-width: 640px;
      background: #F8EEDF;
      border-radius: 18px;
      padding: 1.8rem 1.8rem 1.9rem;
      box-shadow: 0 24px 64px rgba(0,0,0,0.45);
      border: 1px solid rgba(142,22,22,0.18);
    }

    .result-eyebrow {
      font-size: 0.78rem;
      text-transform: uppercase;
      letter-spacing: 0.16em;
      color: var(--bl-red);
      margin-bottom: 0.4rem;
    }

    .result-title {
      font-size: 1.4rem;
      margin-bottom: 0.6rem;
      color: #2b1812;
    }

    .result-text {
      font-size: 0.95rem;
      color: #4f3a2b;
      margin-bottom: 1rem;
    }

    .error-list {
      margin: 0.7rem 0 1rem;
      padding-left: 1.1rem;
      color: #8E1616;
      font-size: 0.9rem;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 0.4rem;
      padding: 0.55rem 1.4rem;
      border-radius: 999px;
      border: 1px solid var(--bl-red);
      background: var(--bl-red);
      color: var(--bl-cream);
      font-size: 0.85rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.08em;
      cursor: pointer;
      text-decoration: none;
      box-shadow: 0 12px 26px rgba(0,0,0,0.45);
    }

    .back-btn span {
      font-size: 1rem;
    }

    .back-btn:hover {
      background: #a61c1c;
    }

    .summary {
      font-size: 0.82rem;
      color: #6a503f;
      margin-top: 0.6rem;
    }

    .summary span {
      display: block;
    }
  </style>
</head>
<body>
  <div class="result-card">
    <?php if (!empty($errors)): ?>
      <div class="result-eyebrow">Form not sent</div>
      <h1 class="result-title">Please fix the details and try again.</h1>
      <p class="result-text">
        We couldn’t send your enquiry because some required information was missing or invalid.
      </p>
      <ul class="error-list">
        <?php foreach ($errors as $err): ?>
          <li><?php echo e($err); ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="javascript:history.back();" class="back-btn">
        <span>↩</span>
        Go back to the form
      </a>
    <?php elseif ($mailSent): ?>
      <div class="result-eyebrow">Thank you</div>
      <h1 class="result-title">Your enquiry has been sent.</h1>
      <p class="result-text">
        Our boom &amp; scissor lift rental team in Gurgaon has received your details.
        We’ll review your requirement and get back to you as soon as possible during working hours.
      </p>

      <div class="summary">
        <span><strong>Name:</strong> <?php echo e($fullName); ?></span>
        <span><strong>Email:</strong> <?php echo e($email); ?></span>
        <span><strong>Contact:</strong> <?php echo e($contactNumber); ?></span>
        <span><strong>Area / Location:</strong> <?php echo e($areaLocation); ?></span>
        <span><strong>Equipment:</strong> <?php echo e($equipment); ?></span>
      </div>

      <a href="index.html" class="back-btn" style="margin-top: 1.2rem;">
        <span>↗</span>
        Back to home
      </a>
    <?php else: ?>
      <div class="result-eyebrow">Something went wrong</div>
      <h1 class="result-title">We couldn’t send your enquiry just now.</h1>
      <p class="result-text">
        There was a problem sending the email from the server.  
        Please try again in a few minutes or contact us directly using the details below.
      </p>
      <div class="summary">
        <span><strong>Call:</strong> +91 99999 99999</span>
        <span><strong>Email:</strong> info@boomliftrentalsgurgaon.com</span>
      </div>
      <a href="javascript:history.back();" class="back-btn" style="margin-top: 1.2rem;">
        <span>↩</span>
        Back to the form
      </a>
    <?php endif; ?>
  </div>
</body>
</html>
