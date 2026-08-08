<?php
// IMPORTANT: YOU WILL NOT NEED TO COPY/PASTE THIS FILE! IT IS ONLY FOR DEMO PURPOSES
// It's likely you can ignore this page, from a code perspective, but I've included comments if you are interested in understanding what is going on here

require_once('dbhelper.php');

if (isset($_POST['submit'])) {

    $ing = $_POST['Ingredient'];
    $quantity = $_POST['Quantity'];

    // Inventory can not go below 0, if the current inventory - quantity inputed, set to 0
    // we check is the ingredient is exists in the database or not. If not we adding new ingredient.
    $exists = getOneRow("SELECT * FROM Ingredient WHERE Name = '{$ing}'");
    
    // Note that the below code is for demo purposes to keep ingredients above 0. In most cases, you will not need to implement this piece
    // check quantity is positive or negative
    if ($quantity > 0) {
        if ($exists != NULL){
            // This means if the quantity is positive and ingredient is already in the database
            // we only need to increase Quantity on hand + quantity entered
            runQuery("UPDATE Ingredient SET Quantity = Quantity + '{$quantity}' WHERE Name = '{$ing}'");
        } else {
            // This means the quantity is positive, but the ingredient is not yet in the database
            // we create a new column for the ingredient we entered
            runQuery("INSERT INTO Ingredient (Ingredient_ID, Name, Quantity) VALUES (NULL, '{$ing}', '{$quantity}')");
        }
    } else {
        if($exists != NULL){
            // This means the quantity is negative, but the ingredient exists in the database
            // First we check quantity on hand, if quantity on hand is less than the quantity we are subtracting we set to 0
            $thisQuant = getOneRow("SELECT Quantity FROM Ingredient WHERE Name = '{$ing}'");
            if($thisQuant['Quantity'] > abs($quantity)){
                runQuery("UPDATE Ingredient SET Quantity = Quantity + '{$quantity}' WHERE Name = '{$ing}'");
            } else {
                runQuery("UPDATE Ingredient SET Quantity = 0 WHERE Name = '{$ing}'");
            }
        } 
        // No action for ingredient no exist in the database and quantity is negative
    } 
    // Most of the time you will only need to use this getRows function, ignore above.
    // Get the data points on the below update button to have update automatically once the button has clicked
    // Data points for column chart: quantity of each ingredient is the y_axis, ingredient name is the x-axis
    // Note that the y-axis MUST have the alias "y" and the x-axis must have the alias "label"


    $message = "Inventory has been Successfully Updated";
}

if (isset($_POST['submit-sales'])) {

    //Make variables points to the value from Sales
    $Amount = $_POST['amount'];
    $Year = $_POST['year'];

    // Insert values into Sales table
    // Sales_ID is NULL because it is auto increment
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES (NULL,'{$Amount}', '{$Year}')");
    $message = "Successfully inserted sales!";
}

// This is the function to reset the sales data
if (isset($_POST['reset-sales'])) {
    runQuery("DELETE FROM Sales");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2019)");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2020)");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2021)");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2022)");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2023)");
    runQuery("INSERT INTO Sales (Sales_ID, Amount, Year) VALUES(NULL, 10000, 2024)");
    $message = "SALES RESET!";
}

// This is the function to reset the ingredients data
if (isset($_POST['reset-ingredients'])) {
    runQuery("DELETE FROM Ingredient");
    runQuery("INSERT INTO Ingredient (Ingredient_ID, Name, Quantity) VALUES(108, 'Sugar', 50)");
    runQuery("INSERT INTO Ingredient (Ingredient_ID, Name, Quantity) VALUES(109, 'Flour', 50)");
    runQuery("INSERT INTO Ingredient (Ingredient_ID, Name, Quantity) VALUES(110, 'Yeast', 50)");
    runQuery("INSERT INTO Ingredient (Ingredient_ID, Name, Quantity) VALUES(111, 'Chocolate', 50)");
    $message = "INGREDIENTS RESET!";
}

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chart Demo</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1 style="text-align: center; padding: 16px;">Modify Chart Data</h1>
        <a class="btn btn-primary" href="chartdemo.php">Back to Chart</a>
        <br><br>
        <div class="row">
            <div class="col">
                <form action="insertDataIntoChart.php" method="POST">
                    <h3>Insert Ingredient Data</h3>
                    <div>
                        <h9>Select an existing ingredient, or enter a new one:</h9><br>
                        <label>Ingredient Name</label>

                        <!-- In this input, users are allow to select existing 
                             ingredient or enter a new ingredient-->

                             <!-- This is how to auto generate uption with existing ingredient -->
                             <input type="text" name="Ingredient" list = "Ingredient" required>
                             <?php
                             echo "<datalist id = 'Ingredient'>";
                             $names = getRows("SELECT Name FROM Ingredient");
                             foreach ($names as $name) {
                            // code...
                                echo "<option value ='".$name['Name']."'>".$name['Name']."</option>";
                            }
                            echo "</datalist>";
                            ?>
                        </div>
                        <div>
                            <label>Quantity</label>
                            <input type="text" name="Quantity" required>
                        </div>
                        <div>
                            <input type="submit" name="submit" value="Update Inventory">
                        </div>
                    </form>
                </div>
                <div class="col">
                   <form action="insertDataIntoChart.php" method="POST">
                    <h3>Insert Sales Data</h3>
                    <div>
                        <!-- Amount of the sale-->
                        <label>Amount: </label>
                        <input type="text" name="amount" required>
                    </div>
                    <div>
                        <!-- Month of sale occur -->
                        <label>Year: </label>
                        <!-- Select function allows you to set range of options -->
                        <select name="year" required>
                            <option value="0"> Select a Year </option>
                            <option value="2019"> 2019 </option>
                            <option value="2020"> 2020 </option>
                            <option value="2021"> 2021 </option>
                            <option value="2022"> 2022 </option>
                            <option value="2023"> 2023 </option>
                            <option value="2024"> 2024 </option>
                        </select>
                    </div>
                    <div>
                        <!-- Submit the data of Amount and Sales -->
                        <input type="submit" name="submit-sales" value="Submit Sale">
                    </div>
                </form>
            </div>

            <div class="col" align="center">
                <center>
                    <form action="insertDataIntoChart.php" method="POST">
                        <input class="btn btn-danger" type="submit" name="reset-sales" value ="Reset All Sales Data to Default">
                        <br><br>
                        <input class="btn btn-danger" type="submit" name="reset-ingredients" value ="Reset All Ingredient Data to Default">
                    </form>
                </center>
            </div>
            
        </div>
        <?php
                    // to display the message once button clicked and submitted
            if (isset($message)) {
                echo '<br><b>'.$message.'</b>';
            }
            ?>
    </div>



</body>
</html>