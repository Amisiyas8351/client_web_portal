<?php
    require_once('../../dbhelper.php'); 
    // start a session, so that we can use the $_SESSION array to store information across pages about a logged in user
    session_start();

    //if already logged in, redirect to homepage
    if(isset($_SESSION['email'])) {
        header('Location: cl_dashboard.php');
    }

    // check if the form was submitted by checking to see if PHP automatically set the $_POST variable
    // if the form was submitted, we want to run the code to verify their login.
    // if not, none of the code inside this block runs --> we skip it and don't do anything
    if (isset($_POST['submit'])) {
        $emailFromForm = $_POST['email'];
        $passwordFromForm = $_POST['password'];

        // construct your query--> note that this does not actually do anything! We need to run the query below.
        $query = "SELECT ClientID, Email, Password FROM Clients WHERE Email = '{$emailFromForm}'";

        // runs the query and returns the one record. We know there should only be one person with a given email
        $record = getOneRow($query);

        // Checks if the username from the form & hashed password matches what is in the DB
        // password_verify is the default php function for checking if a password matches its hash
        if ($record && $record['Email'] == $emailFromForm && password_verify($passwordFromForm, $record['Password'])) {            
            $_SESSION['email'] = $emailFromForm;
            $_SESSION['clientID'] = $record['ClientID']; // also storing clientID as we're going to need that information for when clients submit forms

            // redirect clients to their dashboard
            header('Location: cl_dashboard.php');
        } else {
            // display invalid error message
            $errorMessage = "Invalid email or password.";
        }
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
        
        <title>Client Account Login</title>
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
        <link rel="stylesheet" href="../Client Access CSS/cl_login.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <!-- navbar -->
        <?php include('../../public_navbar.php'); ?>
        
        <main class="page-content">
            <!-- Title Bar -->
            <div class="title-bar"></div>

            <div class="container-1">
                <h1 class="login-title">Client Account Login</h1>

                <form class="login-form" action="cl_login.php" method="POST">
                    <?php
                        if (isset($errorMessage)){
                            echo "<p>".$errorMessage."</p>";
                        }
                    ?>

                    <input class="input-box" type="email" name="email" placeholder="Client Email" required>

                    <input class="input-box" type="password" name="password" placeholder="Password" required>

                    <a class="create-account" href="../../create_account.php">
                        Need an account? Create one with us today!
                    </a>

                    <input class="submit-btn" type="submit" name="submit">
                </form>
            </div>
        </main>
        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>