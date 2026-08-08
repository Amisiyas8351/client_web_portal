<?php 
require_once('../../dbhelper.php'); 
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: cl_login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">   

    <!-- Bootstrap CSS -->
    <link 
        rel="stylesheet" 
        href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css"
    >

    <title>Client Feedback Confirmation Page</title>

    <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
    <link rel="stylesheet" href="../Client Access CSS/cl_confirm_feedback.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link 
        href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" 
        rel="stylesheet"
    >
</head>

<body>

    <!-- Navbar -->
    <?php include('../../client_navbar.php'); ?>

    <!-- Main Page Content -->
    <main class="page-content">

        <!-- Title Bar -->
        <div class="title-bar"></div>

        <!-- Confirmation Card -->
        <div class="container-1">
            <h1 class="confirmation-title">Thank You!</h1>

            <p class="confirmation-message">
                Your feedback has been submitted successfully. We're grateful for your input!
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