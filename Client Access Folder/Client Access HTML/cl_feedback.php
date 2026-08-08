<?php require_once('../../dbhelper.php'); 
session_start();

if (!isset($_SESSION['email'])) {
    header('Location: cl_login.php');
}

$clientID = $_SESSION['clientID'];


if (isset($_POST['submit-feedback'])) {

    $q1 = $_POST['q1'];
    $q2 = $_POST['q2'];
    $q3 = $_POST['q3'];
    $q4 = $_POST['q4'];
    $q5 = $_POST['q5'];
    $q6 = $_POST['q6'];
    $q7 = $_POST['q7'];
    $q8 = $_POST['q8'];

    $query = "INSERT INTO ClientFeedback 
              (ClientID, NavExp, InfoFind, ServiceSpeed, SupportQuality, Communication, ServiceSatisfaction, Professionalism, RecommendToOthers)
              VALUES 
              ('{$clientID}', '{$q1}', '{$q2}', '{$q3}', '{$q4}', '{$q5}', '{$q6}', '{$q7}', '{$q8}')";

    runQuery($query);

    header('Location: cl_confirm_feedback.php?feedback_success=1');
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
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        
        <title>Client Feedback</title>
        <link rel="stylesheet" href="../Client Access CSS/cl_feedback.css">
        <link rel="stylesheet" href="../../employee_access_portal/header.footer.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    </head>
    <body>
        <!-- navbar -->
        <?php include('../../client_navbar.php'); ?>

        <div class = "image">
            <h1 class = "welcome-title">Client Feedback</h1>
            <p class = "welcome-message">We value your input and would like to hear about your experience with our services.</p>
        </div>

        <div class = "form-container">
            <h2 class = "form-title">Client Feedback</h2>
            <p class = "rating-description"><i>You can rate your experience from 1 to 10 (1 being very dissatisfied, 10 being very satisfied)</i></p>
            <form class="appointment-form" action="cl_feedback.php" method="POST">
                <div class="question-container">
                    <p class="question-text">How was your experience navigating through our website?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q1" value="1" id="q1-1" required><label for="q1-1">1</label>
                        <input class="rating" type="radio" name="q1" value="2" id="q1-2"><label for="q1-2">2</label>
                        <input class="rating" type="radio" name="q1" value="3" id="q1-3"><label for="q1-3">3</label>
                        <input class="rating" type="radio" name="q1" value="4" id="q1-4"><label for="q1-4">4</label>
                        <input class="rating" type="radio" name="q1" value="5" id="q1-5"><label for="q1-5">5</label>
                        <input class="rating" type="radio" name="q1" value="6" id="q1-6"><label for="q1-6">6</label>
                        <input class="rating" type="radio" name="q1" value="7" id="q1-7"><label for="q1-7">7</label>
                        <input class="rating" type="radio" name="q1" value="8" id="q1-8"><label for="q1-8">8</label>
                        <input class="rating" type="radio" name="q1" value="9" id="q1-9"><label for="q1-9">9</label>
                        <input class="rating" type="radio" name="q1" value="10" id="q1-10"><label for="q1-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How easy was it to find the information you needed on our website?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q2" value="1" id="q2-1" required><label for="q2-1">1</label>
                        <input class="rating" type="radio" name="q2" value="2" id="q2-2"><label for="q2-2">2</label>
                        <input class="rating" type="radio" name="q2" value="3" id="q2-3"><label for="q2-3">3</label>
                        <input class="rating" type="radio" name="q2" value="4" id="q2-4"><label for="q2-4">4</label>
                        <input class="rating" type="radio" name="q2" value="5" id="q2-5"><label for="q2-5">5</label>
                        <input class="rating" type="radio" name="q2" value="6" id="q2-6"><label for="q2-6">6</label>
                        <input class="rating" type="radio" name="q2" value="7" id="q2-7"><label for="q2-7">7</label>
                        <input class="rating" type="radio" name="q2" value="8" id="q2-8"><label for="q2-8">8</label>
                        <input class="rating" type="radio" name="q2" value="9" id="q2-9"><label for="q2-9">9</label>
                        <input class="rating" type="radio" name="q2" value="10" id="q2-10"><label for="q2-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How would you rate the speed of our service delivery?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q3" value="1" id="q3-1" required><label for="q3-1">1</label>
                        <input class="rating" type="radio" name="q3" value="2" id="q3-2"><label for="q3-2">2</label>
                        <input class="rating" type="radio" name="q3" value="3" id="q3-3"><label for="q3-3">3</label>
                        <input class="rating" type="radio" name="q3" value="4" id="q3-4"><label for="q3-4">4</label>
                        <input class="rating" type="radio" name="q3" value="5" id="q3-5"><label for="q3-5">5</label>
                        <input class="rating" type="radio" name="q3" value="6" id="q3-6"><label for="q3-6">6</label>
                        <input class="rating" type="radio" name="q3" value="7" id="q3-7"><label for="q3-7">7</label>
                        <input class="rating" type="radio" name="q3" value="8" id="q3-8"><label for="q3-8">8</label>
                        <input class="rating" type="radio" name="q3" value="9" id="q3-9"><label for="q3-9">9</label>
                        <input class="rating" type="radio" name="q3" value="10" id="q3-10"><label for="q3-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How would you rate the quality of customer support?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q4" value="1" id="q4-1" required><label for="q4-1">1</label>
                        <input class="rating" type="radio" name="q4" value="2" id="q4-2"><label for="q4-2">2</label>
                        <input class="rating" type="radio" name="q4" value="3" id="q4-3"><label for="q4-3">3</label>
                        <input class="rating" type="radio" name="q4" value="4" id="q4-4"><label for="q4-4">4</label>
                        <input class="rating" type="radio" name="q4" value="5" id="q4-5"><label for="q4-5">5</label>
                        <input class="rating" type="radio" name="q4" value="6" id="q4-6"><label for="q4-6">6</label>
                        <input class="rating" type="radio" name="q4" value="7" id="q4-7"><label for="q4-7">7</label>
                        <input class="rating" type="radio" name="q4" value="8" id="q4-8"><label for="q4-8">8</label>
                        <input class="rating" type="radio" name="q4" value="9" id="q4-9"><label for="q4-9">9</label>
                        <input class="rating" type="radio" name="q4" value="10" id="q4-10"><label for="q4-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How clear and helpful was the communication you received?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q5" value="1" id="q5-1" required><label for="q5-1">1</label>
                        <input class="rating" type="radio" name="q5" value="2" id="q5-2"><label for="q5-2">2</label>
                        <input class="rating" type="radio" name="q5" value="3" id="q5-3"><label for="q5-3">3</label>
                        <input class="rating" type="radio" name="q5" value="4" id="q5-4"><label for="q5-4">4</label>
                        <input class="rating" type="radio" name="q5" value="5" id="q5-5"><label for="q5-5">5</label>
                        <input class="rating" type="radio" name="q5" value="6" id="q5-6"><label for="q5-6">6</label>
                        <input class="rating" type="radio" name="q5" value="7" id="q5-7"><label for="q5-7">7</label>
                        <input class="rating" type="radio" name="q5" value="8" id="q5-8"><label for="q5-8">8</label>
                        <input class="rating" type="radio" name="q5" value="9" id="q5-9"><label for="q5-9">9</label>
                        <input class="rating" type="radio" name="q5" value="10" id="q5-10"><label for="q5-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How satisfied were you with our services?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q6" value="1" id="q6-1" required><label for="q6-1">1</label>
                        <input class="rating" type="radio" name="q6" value="2" id="q6-2"><label for="q6-2">2</label>
                        <input class="rating" type="radio" name="q6" value="3" id="q6-3"><label for="q6-3">3</label>
                        <input class="rating" type="radio" name="q6" value="4" id="q6-4"><label for="q6-4">4</label>
                        <input class="rating" type="radio" name="q6" value="5" id="q6-5"><label for="q6-5">5</label>
                        <input class="rating" type="radio" name="q6" value="6" id="q6-6"><label for="q6-6">6</label>
                        <input class="rating" type="radio" name="q6" value="7" id="q6-7"><label for="q6-7">7</label>
                        <input class="rating" type="radio" name="q6" value="8" id="q6-8"><label for="q6-8">8</label>
                        <input class="rating" type="radio" name="q6" value="9" id="q6-9"><label for="q6-9">9</label>
                        <input class="rating" type="radio" name="q6" value="10" id="q6-10"><label for="q6-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">How satisfied are you with the professionalism of our team?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q7" value="1" id="q7-1" required><label for="q7-1">1</label>
                        <input class="rating" type="radio" name="q7" value="2" id="q7-2"><label for="q7-2">2</label>
                        <input class="rating" type="radio" name="q7" value="3" id="q7-3"><label for="q7-3">3</label>
                        <input class="rating" type="radio" name="q7" value="4" id="q7-4"><label for="q7-4">4</label>
                        <input class="rating" type="radio" name="q7" value="5" id="q7-5"><label for="q7-5">5</label>
                        <input class="rating" type="radio" name="q7" value="6" id="q7-6"><label for="q7-6">6</label>
                        <input class="rating" type="radio" name="q7" value="7" id="q7-7"><label for="q7-7">7</label>
                        <input class="rating" type="radio" name="q7" value="8" id="q7-8"><label for="q7-8">8</label>
                        <input class="rating" type="radio" name="q7" value="9" id="q7-9"><label for="q7-9">9</label>
                        <input class="rating" type="radio" name="q7" value="10" id="q7-10"><label for="q7-10">10</label>
                    </div>
                </div>

                <div class="question-container">
                    <p class="question-text">Would you recommend Factorial Financial to others?</p>
                    <div class="scale">
                        <input class="rating" type="radio" name="q8" value="1" id="q8-1" required><label for="q8-1">1</label>
                        <input class="rating" type="radio" name="q8" value="2" id="q8-2"><label for="q8-2">2</label>
                        <input class="rating" type="radio" name="q8" value="3" id="q8-3"><label for="q8-3">3</label>
                        <input class="rating" type="radio" name="q8" value="4" id="q8-4"><label for="q8-4">4</label>
                        <input class="rating" type="radio" name="q8" value="5" id="q8-5"><label for="q8-5">5</label>
                        <input class="rating" type="radio" name="q8" value="6" id="q8-6"><label for="q8-6">6</label>
                        <input class="rating" type="radio" name="q8" value="7" id="q8-7"><label for="q8-7">7</label>
                        <input class="rating" type="radio" name="q8" value="8" id="q8-8"><label for="q8-8">8</label>
                        <input class="rating" type="radio" name="q8" value="9" id="q8-9"><label for="q8-9">9</label>
                        <input class="rating" type="radio" name="q8" value="10" id="q8-10"><label for="q8-10">10</label>
                    </div>
                </div>
                <button type="submit" name = "submit-feedback" class="custom-btn">Submit Feedback</button>
            </form>
        </div>

        <!-- Footer -->
        <?php include('../../footer.php'); ?>
    </body>
</html>