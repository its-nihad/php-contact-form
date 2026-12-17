<?php
session_start();

// ---- Settings: change these ----
const RECIPIENT   = 'pesadict11@gmail.com';   // where messages are delivered
const SITE_NAME   = 'My Website';        // used in the email subject
const FROM_EMAIL  = 'itsniihaad@gmail.com'; // should be an address on your own domain
const MIN_SECONDS = 5;                   // minimum seconds between submissions

function back(string $type, string $message, array $errors = [], array $old = []): never
{
    $_SESSION['flash']  = ['type' => $type, 'message' => $message];
    $_SESSION['errors'] = $errors;
    $_SESSION['old']    = $old;
    header('Location: index.php');
    exit;
}

// Strip line breaks so user input can't inject extra mail headers
function clean_line(string $value): string
{
    return trim(preg_replace('/[\r\n]+/', ' ', $value));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// CSRF check
$token = $_POST['csrf_token'] ?? '';
if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    back('error', 'Your session expired. Reload the page and send the message again.');
}

// Honeypot: bots fill the hidden field, so pretend it worked
if (!empty($_POST['website'])) {
    back('success', 'Message sent. We will reply to the email address you gave.');
}

// Simple rate limit per session
$now = time();
if (isset($_SESSION['last_submit']) && ($now - $_SESSION['last_submit']) < MIN_SECONDS) {
    back('error', 'You are sending messages too quickly. Wait a few seconds and try again.');
}

$name    = clean_line((string)($_POST['name'] ?? ''));
$email   = clean_line((string)($_POST['email'] ?? ''));
$subject = clean_line((string)($_POST['subject'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$old = ['name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message];

// Validation
$errors = [];

if ($name === '' || mb_strlen($name) < 2) {
    $errors['name'] = 'Enter your name (at least 2 characters).';
} elseif (mb_strlen($name) > 100) {
    $errors['name'] = 'Keep your name under 100 characters.';
}

if ($email === '') {
    $errors['email'] = 'Enter your email address.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 254) {
    $errors['email'] = 'Enter a valid email address, like name@example.com.';
}

if (mb_strlen($subject) > 150) {
    $errors['subject'] = 'Keep the subject under 150 characters.';
}

if ($message === '' || mb_strlen($message) < 10) {
    $errors['message'] = 'Write a message of at least 10 characters.';
} elseif (mb_strlen($message) > 5000) {
    $errors['message'] = 'Keep the message under 5,000 characters.';
}

if ($errors) {
    back('error', 'Fix the highlighted fields and send again.', $errors, $old);
}

// Build and send the email
$mailSubject = SITE_NAME . ' contact: ' . ($subject !== '' ? $subject : 'New message');

$body  = "Name: {$name}\n";
$body .= "Email: {$email}\n\n";
$body .= $message . "\n";

$headers = [
    'From'         => SITE_NAME . ' <' . FROM_EMAIL . '>',
    'Reply-To'     => $name . ' <' . $email . '>',
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/plain; charset=UTF-8',
    'X-Mailer'     => 'PHP/' . PHP_VERSION,
];

$sent = mail(RECIPIENT, '=?UTF-8?B?' . base64_encode($mailSubject) . '?=', $body, $headers);

if ($sent) {
    $_SESSION['last_submit'] = $now;
    // New token after a successful send
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    back('success', 'Message sent. We will reply to the email address you gave.');
}

back('error', 'The message could not be sent. Try again in a few minutes.', [], $old);