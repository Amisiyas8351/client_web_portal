<?php
    require_once('../dbhelper.php');
    // start a session, so that we can use the $_SESSION array to store information across pages about a logged in user
    session_start();


    //if already logged in, redirect to homepage
    if(isset($_SESSION['employee_email'])) {
        header('Location: e_dashboard.php');
        exit;
    }

 
    if (isset($_POST['submit'])) {
        $emailFromForm = $_POST['email'];
        $passwordFromForm = $_POST['password'];

      
        $query = "SELECT employeeID, employee_email, employee_password FROM Employees WHERE employee_email = '{$emailFromForm}'";

      
        $record = getOneRow($query);

        // Checks if the username from the form & hashed password matches what is in the DB
        if ($record && password_verify($passwordFromForm, $record['employee_password'])) {

            $_SESSION['employee_email'] = $record['employee_email'];
            $_SESSION['employeeID'] = $record['employeeID'];

            header('Location: e_dashboard.php');
            exit;

        } else {
            $errorMessage = "Invalid username or password.";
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
        
        <title>Employee Account Login</title>
        <link rel="stylesheet" href="../Client Access Folder/Client Access CSS/cl_login.css">
        <link rel="stylesheet" href = "header.footer.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

                
    </head>
    <body>
        <!-- navbar -->
        <?php include('../public_navbar.php'); ?>
        
        <main class="page-content">
            <!-- Title Bar -->
            <div class="title-bar"></div>

            <div class="container-1">
                <h1 class="login-title">Employee Account Login</h1>

             <form class = "login-form" action="e_login.php" method = "POST">
                <?php
                    // if there is an errorMessage (from above), display it
                    if (isset($errorMessage)){
                        echo "<p>".$errorMessage."</p>";
                    }
                ?>
                <input class = "input-box" type = "email" name = "email" placeholder = "Employee Email"required>
                <br>
                <input class = "input-box" type = "password" name = "password" placeholder =  "Password" required>
                <br>
                <br>
                <input class = "submit-btn" type = "submit" name = "submit">
            </form>
            </div>
        </main>
        <!-- Footer -->
        <?php include('../footer.php'); ?>
    </body>
</html>