<?php
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

$to = "lsmith2559@gmail.com";
$subject = "New Contact Form Message";

$email_message = "Name: " . $first_name . " " . $last_name . "\n";
$email_message .= "Email: " . $email . "\n";
$email_message .= "Phone: " . $phone . "\n\n";
$email_message .= "Message:\n" . $message;

$headers = "From: no-reply@factorialfinancial.com" . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";

mail($to, $subject, $email_message, $headers);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
        
        <title>Message Received</title>

        <link rel="stylesheet" href="styles.css"/>
        <link rel="stylesheet" href="employee_access_portal/header.footer.css"/>
    </head>

    <body>

        <?php include('public_navbar.php'); ?>

        <div class="container">
            <h2 class="section-title">Message Received</h2>

            <p class="section-text">
                Thank you, <?php echo $first_name; ?>. Your message has been received.
            </p>

            <div class="contact-box">
                <p><strong>Name:</strong> <?php echo $first_name . " " . $last_name; ?></p>
                <p><strong>Email:</strong> <?php echo $email; ?></p>
                <p><strong>Phone:</strong> <?php echo $phone; ?></p>
                <p><strong>Message:</strong> <?php echo $message; ?></p>
            </div>

            <br>

            <a href="contact.php" class="btn">Back to Contact Page</a>
        </div>

        <!-- footer -->
        <?php include('footer.php'); ?>

    </body>
</html>