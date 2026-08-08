<?php
require_once('../dbhelper.php');
require_once('charthelper.php');
session_start();
if (!isset($_SESSION['managerID'])) {
    header('Location: m_acc_login.php');
    exit();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2" crossorigin="anonymous">

    <title>Performance Dashboard</title>
    <link rel="stylesheet" href="m_performance_dash.css" />
    <link rel="stylesheet" href="../employee_access_portal/manager_employee_header.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  </head>
  <body>

    <?php include('../manager_navbar.php'); ?>

    <div class="image">
      <h1 class="welcome-title">Performance Dashboard</h1>
      <p class="welcome-message">Here you can review company YTD, ratings, and overall company performance.</p>
    </div>

    <div class="container">
      <div class="content-wrapper">

        <h1 class="main-title">Performance Dashboard</h1>

        <!-- Chart 1: Total Revenue by Year -->
        <div class="section">
          <h2 class="sub-title">Total Revenue by Year</h2>
          <div class="perform-container chart-box">
            <?php
              $dataPoints = getRows("SELECT SUM(Total) AS y, YEAR(OrderDate) AS x
                                     FROM Orders
                                     GROUP BY YEAR(OrderDate)
                                     ORDER BY YEAR(OrderDate) ASC;");
              $x = array_column($dataPoints, 'x');
              $y = array_map('floatval', array_column($dataPoints, 'y'));

              generateChart($x, $y, 'column', 'Total Revenue by Year', 'Year', 'Total Revenue ($)');
            ?>
          </div>
        </div>

        <!-- Chart 2: Service Request Distribution -->
        <div class="section">
          <h2 class="sub-title">Service Request Distribution</h2>
          <div class="perform-container chart-box">
            <?php
              $dataPoints = getRows("SELECT COUNT(*) AS y, s.Service_type AS x
                                     FROM ServiceRequests sr
                                     JOIN Services s ON sr.ServiceID = s.ServiceID
                                     GROUP BY sr.ServiceID, s.Service_type
                                     ORDER BY sr.ServiceID ASC;");
              $x     = array_column($dataPoints, 'x');
              $y_raw = array_map('floatval', array_column($dataPoints, 'y'));
              $total = array_sum($y_raw);
              $y = array_map(function($v) use ($total) {
                  return round(($v / $total) * 100, 0);
              }, $y_raw);

              generateChart($x, $y, 'pie', 'Service Request Distribution');
            ?>
          </div>
        </div>

        <!-- Chart 3: Client Satisfaction Scores -->
        <div class="section">
          <h2 class="sub-title">Client Satisfaction Scores</h2>
          <div class="perform-container chart-box">
            <?php
              $row = getOneRow("SELECT
                                    ROUND(AVG(NavExp), 2)              AS 'Navigation',
                                    ROUND(AVG(InfoFind), 2)            AS 'Info Findability',
                                    ROUND(AVG(ServiceSpeed), 2)        AS 'Service Speed',
                                    ROUND(AVG(SupportQuality), 2)      AS 'Support Quality',
                                    ROUND(AVG(Communication), 2)       AS 'Communication',
                                    ROUND(AVG(ServiceSatisfaction), 2) AS 'Satisfaction',
                                    ROUND(AVG(Professionalism), 2)     AS 'Professionalism',
                                    ROUND(AVG(RecommendToOthers), 2)   AS 'Recommend'
                                FROM ClientFeedback;");

              $x = array_keys($row);
              $y = array_map('floatval', array_values($row));

              generateChart($x, $y, 'column', 'Avg Client Satisfaction by Category', 'Category', 'Average Score');
            ?>
          </div>
        </div>

        <!-- Back Button -->
        <div class="button-group-single">
          <a href="m_dashboard.php">
            <button class="custom-btn">Back to Dashboard</button>
          </a>
        </div>

      </div>
    </div>

    <?php include('../footer.php'); ?>
  </body>
</html>