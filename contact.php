<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">
        
        <title>Contact Us</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css"/>
        <link rel="stylesheet" href="employee_access_portal/header.footer.css"/>
    </head>

    <body>

        <?php include('public_navbar.php'); ?>

        <div class="image-2">
            <h1 class="welcome-title-2">Contact Us</h1>
            <p class="welcome-message-2">
                We are here to help you with your financial planning needs. Reach out for a quote, 
                information session, or introduction meeting by using the form below or by emailing us. 
                We are excited to get in contact with you!
            </p>
        </div>

        <!-- contact section -->
        <div class="container contact-container">

            <!-- left side (form) -->
            <form class="contact-box" style="flex: 1;" method="POST" action="https://formsubmit.co/lsmith2559@gmail.com">
                <h2 class="section-title">Send Us a Message</h2>

                <div class="form-row">
                    <div class="form-group">
                        <input type="text" name="first_name" placeholder="First Name" required>
                    </div>

                    <div class="form-group">
                        <input type="text" name="last_name" placeholder="Last Name" required>
                    </div>
                </div>

                <div class="form-group">
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>

                <div class="form-group">
                    <input type="text" name="phone" placeholder="Phone Number" required>
                </div>

                <div class="form-group">
                    <textarea name="message" rows="4" placeholder="Message" required></textarea>
                </div>

                <div class="form-group">
                    <label class="checkbox-positioning">
                        <input type="checkbox" required> I agree to be contacted
                    </label>
                </div>

                <button class="btn" type="submit">Submit</button>
            </form>

            <!-- right side (info) -->
            <div style="flex: 1; display: flex; flex-direction: column; gap: 16px;">

                <div class="contact-box">
                    <h2 class="section-title">Get in Touch</h2>

                    <p class="section-text">
                        Reach out to us directly or visit our office.
                    </p>

                    <p><strong>Address:</strong><br>
                    19929 Wheelwright Drive<br>
                    Montgomery Village, MD 20886</p>

                    <br>

                    <p><strong>Email:</strong><br>
                    contact@factorialfinancial.com</p>

                    <br>

                    <p><strong>Hours of Operation:</strong><br>
                    Monday - Friday: 8:00 AM - 5:00 PM</p>

                    <br>

                    <p><strong>Phone:</strong><br>
                    (301) 503-5623</p>
                </div>

                <div class="contact-box">
                    <h2 class="section-title">Schedule a Consultation</h2>

                    <p class="section-text">
                        Book a meeting with one of our financial advisors.
                    </p>

                    <a href="Client Access Folder/Client Access HTML/cl_login.php" class="btn-outline">Book Appointment</a>
                </div>

            </div>

        </div>

        <!-- footer -->
        <?php include('footer.php'); ?>

    </body>
</html>