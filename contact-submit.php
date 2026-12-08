<?php
// Contact form handler for XAMPP / PHP hosting.
// Configure PHP mail() with a real SMTP/sendmail service before using this on localhost.
$recipient = "hello@footprintsthroughtime.com";
$siteName = "Footprints Through Time";

function clean_input($value) {
    return trim(str_replace(array("\r", "\n"), '', $value));
}
function show_result($title, $message, $success = false) {
    $color = $success ? '#c6a45a' : '#e7a18d';
    echo '<!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . htmlspecialchars($title) . ' | Footprints Through Time</title>';
    echo '<body style="margin:0;background:#10100f;color:#f4efe4;font-family:Arial,sans-serif;display:grid;place-items:center;min-height:100vh;padding:24px">';
    echo '<main style="max-width:560px;background:#1d1c19;border:1px solid rgba(198,164,90,.35);border-radius:18px;padding:36px">';
    echo '<p style="color:' . $color . ';letter-spacing:3px;text-transform:uppercase;font-size:11px">Footprints Through Time</p>';
    echo '<h1 style="font-family:Georgia,serif;font-weight:normal">' . htmlspecialchars($title) . '</h1>';
    echo '<p style="line-height:1.7;color:#c9c1b4">' . htmlspecialchars($message) . '</p>';
    echo '<a href="contact.php" style="display:inline-block;margin-top:18px;color:#e0c47d">← Back to contact</a></main></body></html>';
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php"); exit;
}
$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$topic = clean_input($_POST["topic"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || $topic === "" || $message === "") {
    show_result("Please check your details", "Please return to the contact form and complete all required fields with a valid email address."); exit;
}
if (strlen($name) > 100 || strlen($email) > 150 || strlen($message) > 5000) {
    show_result("Message too long", "Please shorten your details and try again."); exit;
}
$subject = "Website enquiry: " . $topic;
$body = "New enquiry from the Footprints Through Time website\n\n"
      . "Name: " . $name . "\nEmail: " . $email . "\nEnquiry type: " . $topic
      . "\n\nMessage:\n" . $message . "\n";
$headers = "From: website@" . ($_SERVER["HTTP_HOST"] ?? "localhost") . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

if (@mail($recipient, $subject, $body, $headers)) {
    show_result("Thank you for reaching out", "Your enquiry has been submitted. We appreciate your interest in Footprints Through Time.", true);
} else {
    show_result("Email service not configured yet", "The website form is working, but the server could not send the email. Configure SMTP/sendmail in XAMPP or your hosting control panel, then try again.");
}
?>
