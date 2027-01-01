
<?php

require_once __DIR__ . '/../../../core/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

require_once __DIR__ . '/../../../core/validation.php';

// Validate submitted fields.

$fullName = fieldValue('full_name', 120);
$email = emailInput();
$subject = fieldValue('subject', 150);
$message = fieldValue('message', 3000);

// Save the message in the database.

queryDb(
    'INSERT INTO contact_messages
        (full_name, email, subject, message)
     VALUES (?, ?, ?, ?)',
    [
        $fullName,
        $email,
        $subject,
        $message
    ]
);

// Redirect with success notification.

redirect(
    'contact.php',
    'Thank you for contacting OUTFIQUE! Your message has been received. Our team will get back to you soon.'
);
