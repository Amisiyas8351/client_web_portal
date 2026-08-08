<!DOCTYPE html>
<html lang="en">
    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

        <!-- Bootstrap CSS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
        
        <title>Home - Factorial Financial</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="styles.css"/>
        <link rel="stylesheet" href="employee_access_portal/header.footer.css"/>
    </head>

    <body>

        <?php include('public_navbar.php'); ?>

        <div class="image-2">
            <h1 class="welcome-title-2">Welcome to Factorial Financial</h1>
            <p class="welcome-message-2">
                Your trusted partner in building long-term wealth through personalized financial planning and strategic investment management.
            </p>
        </div>

<!--- approach -->

        <div class="hero">
            <h1 class="section-title">Our Approach</h1>
            <p class="section-text">
                At Factorial Financial, we believe in a disciplined, client-centered approach to
                wealth management. We focus on understanding your unique goals and creating a
                customized plan that evolves with your needs.
            </p>
            <div class="card-container">
                <div class="card">
                    <h3>Personalized Planning</h3>
                    <p>
                        We take the time to understand your financial situation and create a plan
                        tailored specifically to your goals.
                    </p>
                </div>

                <div class="card">
                    <h3>Trustworthy Tax Filing</h3>
                    <p>
                        We pride ourselves in trust and integrity as we work with your personal information to file taxes on your behalf.
                    </p>
                </div>

                <div class="card">
                    <h3>Business Friendly</h3>
                    <p>
                        We focus on sustainable strategies to help you and your business achieve long-term financial success.
                    </p>
                </div>
            </div>
        </div>

        
<!--- image carousel -->

        <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
          </div>
          <div class="carousel-inner">

            <div class="carousel-item active">
            <div class="image-wrapper">
              <img src="https://images.pexels.com/photos/5467574/pexels-photo-5467574.jpeg" class="d-block w-100" alt="Slide 1">
              <div class="carousel-caption d-block">
                <h5>Individual Services</h5>
                <p>In order to build and preserve your personal wealth you need wisdom and guidance but most importantly you need advice that will truly address your real financial needs. At Factorial Financial we strive to provide you with great and personalized financial services.</p>
                <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">More Services</a>
              </div>
            </div>
            </div>

            <div class="carousel-item">
            <div class="image-wrapper">
              <img src="https://images.pexels.com/photos/8837506/pexels-photo-8837506.jpeg" class="d-block w-100" alt="Slide 2">
              <div class="carousel-caption d-block">
                <h5>Business Services</h5>
                <p>We are in business to take care of your books, so you can concentrate on what is the most important for you: Your core business. Every month and/or quarter, we perform the tasks that form a solid foundation for your company's accounting system by reconciling your bank accounts.</p>
                <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">More Services</a>
              </div>
            </div>
            </div>

            <div class="carousel-item">
            <div class="image-wrapper">
              <img src="https://images.pexels.com/photos/7821684/pexels-photo-7821684.jpeg" class="d-block w-100" alt="Slide 3">
              <div class="carousel-caption d-block">
                <h5>Tax Services</h5>
                <p>We are committed to help you reduce your tax liability. That's why we help you find the best tax saving strategies to maximize your after-tax income. In order to keep up with our mastery of new tax law and regulations, and complex tax code we frequently attend tax seminars.</p>
                <a href="https://bmgt407.rhsmith.umd.edu/~bmgt407_2026s_03/services.php">More Services</a>
              </div>
            </div>
            </div>

          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
    <!-- get started -->

        <div class="container">
            <h2 class="section-title">Ready to Get Started?</h2>

            <p class="section-text">
                Join clients who trust Factorial Financial with their financial future.
            </p>

            <div style="text-align: center;">
                <a href="Client Access Folder/Client Access HTML/cl_login.php" class="btn">
                    Schedule a Consultation
                </a>
            </div>
        </div>
    </div>

        <!-- footer -->
        <?php include('footer.php'); ?>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>