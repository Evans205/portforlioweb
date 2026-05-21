<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get values safely
    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $subject = htmlspecialchars($_POST["subject"]);
    $message = htmlspecialchars($_POST["message"]);

    // You can save to DB or send via email
    // Example: simple echo
    echo "Thank you, $name. Your message has been received.";
} else {
    echo "Invalid request.";
}
?>
