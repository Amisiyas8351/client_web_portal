<?php 

// NOTE, TO USE THIS DEMO:
// YOU WILL NEED TO REQUIRE CHARTHELPER (DO NOT CHANGE ANYTHING IN IT!!!)
// Copy and paste the snippets for charts as needed, modifying (1) the dataPoints query, and (2) the chart & axis titles.
// NOTE how I included elements of the bootstrap grid- you can show charts in their own "col" and modify the width accordingly

// REQUIRE THE NEEDED FILES
require_once 'dbhelper.php';
require_once 'charthelper.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart Demo</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; padding: 16px;">EXAMPLE CHARTS DEMO</h1>
        <a class="btn btn-primary" href="insertDataIntoChart.php">Add Data Points to Chart</a>
        <br><br>
        <div class="row">
            <div class="col-6">
                <!-- BAR CHART -->
                <?php

                    // STEP 1: GET YOUR DATA. In this case, I am using Sales Data
                    // In your query, you MUST label your y-axis column as 'y' and your x-axis column as 'x'
                    $dataPoints = getRows("SELECT SUM(Amount) AS y, Year AS x FROM Sales GROUP BY Year ORDER BY Year");

                    // STEP 2: INCLUDE & DO NOT MODIFY THE LINES BELOW. This creates your X & Y variables for the chart
                    $x = array_column($dataPoints, 'x');
                    $y = array_map('floatval', array_column($dataPoints, 'y'));

                    echo "<h2>Bar Chart: Sales by Year</h2>";
                    generateChart(
                        $x,
                        $y,
                        'bar',                // type, needs to be "bar", "line", "column", or "pie"
                        'Sales by Year',      // chart title
                        'Year',               // x-axis title
                        'Total Sales'         // y-axis title
                    );
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <!-- LINE CHART -->
                <?php


                    // STEP 1: GET YOUR DATA. In this case, I am using Sales Data
                    // In your query, you MUST label your y-axis column as 'y' and your x-axis column as 'x'
                    $dataPoints = getRows("SELECT SUM(Amount) AS y, Year AS x FROM Sales GROUP BY Year ORDER BY Year");

                    // STEP 2: INCLUDE & DO NOT MODIFY THE LINES BELOW. This creates your X & Y variables for the chart
                    $x = array_column($dataPoints, 'x');
                    $y = array_map('floatval', array_column($dataPoints, 'y'));

                    echo "<h2>Line Chart: Sales Trend</h2>";
                    generateChart(
                        $x,
                        $y,
                        'line',                     // type, needs to be "bar", "line", "column", or "pie"
                        'Sales Trend Over Years',   // chart title
                        'Year',                     // x-axis title
                        'Total Sales'               // y-axis title
                    );
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <!-- COLUMN CHART -->
                <?php

                    // STEP 1: GET YOUR DATA. In this case, I am using Ingredients & their labels:
                    // In your query, you MUST label your y-axis column as 'y' and your x-axis column as 'x'
                    $dataPoints = getRows("SELECT Quantity AS y, Name AS x FROM Ingredient");
                    // I NEED TO INCLUDE THE BELOW TWO LINES TO SPLIT X and Y, copy and paste these verbatim:
                    $x = array_column($dataPoints, 'x');
                    $y = array_map('floatval', array_column($dataPoints, 'y'));


                    echo "<h2>Column Chart: Ingredients in Stock</h2>";
                    generateChart(
                        $x,
                        $y,
                        'column',                   // type, needs to be "bar", "line", "column", or "pie"
                        'Ingredients in Stock',     // chart title
                        'Ingredient',               // x-axis title
                        'Quantity'                  // y-axis title
                    );
                ?>
            </div>
        </div>

        <div class="row">
            <div class="col">
                <!-- PIE CHART -->
                <?php

                    // STEP 1: GET YOUR DATA. In this case, I am using Sales Data
                    // In your query, you MUST label your y-axis column as 'y' and your x-axis column as 'x'
                    $dataPoints = getRows("SELECT SUM(Amount) AS y, Year AS x FROM Sales GROUP BY Year ORDER BY Year");

                    // STEP 2: INCLUDE & DO NOT MODIFY THE LINES BELOW. This creates your X & Y variables for the chart
                    // For pie charts, we will use y_raw for the raw y data, and convert to percentages in step 3
                    $x = array_column($dataPoints, 'x');
                    $y_raw = array_map('floatval', array_column($dataPoints, 'y'));

                    // STEP 3: UNIQUE FOR PIE CHARTS!!
                    // For a pie, we need to calculate the % of the total to accurately display the data
                    // Again, you can copy & paste here
                    $total = array_sum($y_raw);
                    $y = array_map(function($v) use ($total) {
                        return round(($v / $total) * 100, 0);
                    }, $y_raw);

                    echo "<h2>Pie Chart: Sales Distribution</h2>";
                    // NOTE: For pie charts, generateChart will ignore axis titles, no need to include them
                    generateChart(
                        $x,
                        $y,
                        'pie',                          // type
                        'Sales Distribution by Year'    // chart title
                    ); 
                ?>
            </div>
        </div>
        
    </div>



</body>
</html>
