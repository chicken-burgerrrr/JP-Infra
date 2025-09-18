<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name  = htmlspecialchars(trim($_POST["name"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $email = htmlspecialchars(trim($_POST["email"]));

    // Your email
    $to = "sagar0sawant9@gmail.com";  // 🔴 replace with your email
    $subject = "New Form Submission";

    // Message body
    $message = "
    Name: $name \n
    Phone: $phone \n
    Email: $email \n
    ";

    // Headers
    $headers = "From: no-reply@yourdomain.com\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send email
    if (mail($to, $subject, $message, $headers)) {
        echo "<h2>✅ Thank you, your form has been submitted!</h2>";
    } else {
        echo "<h2>❌ Sorry, something went wrong. Try again later.</h2>";
    }
}
?>
