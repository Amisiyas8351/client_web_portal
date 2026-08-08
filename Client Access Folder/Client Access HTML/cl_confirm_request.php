<?php require_once('../../dbhelper.php'); 
session_start();
// protecting page using 'clientID' instead of 'email' as we need this foreign key later on to make it easier to do lookups, we already have the clientID session from creating it as the client logged in
if (!isset($_SESSION['email'])) {
    header('Location: cl_login.php');
}
?>
<!DOCTYPE html>
<html>
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        
        <title>Client Request Confirmation Page</title>
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
        <link rel="stylesheet" href="../Client Access CSS/cl_confirm_request.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <!-- navbar -->
        <?php include('../../client_navbar.php'); ?>

        <main class="page-content">
            <!-- Title Bar -->
            <div class="title-bar">
            </div>

            <div class="container-1">
                <h1 class="confirmation-title">Thank You!</h1>
                <p class="confirmation-message">
                    Your request has been submitted successfully. We will review your request and get back to you. You can now head back to your dashboard.
                </p>
                <a href="cl_dashboard.php">
                    <button class="dashboard-link">
                        Return to Dashboard
                    </button>
                </a>
            </div>
        </main>

        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>