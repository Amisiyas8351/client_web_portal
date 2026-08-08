<?php

$row1 = array('UID' => 123456789, 'Name' => 'John Smith', 'Year' => 2018);
$row2 = array('UID' => 111222333, 'Name' => 'Cyrus Saadat', 'Year' => 2020);
$row3 = array('UID' => 444555666, 'Name' => 'Hassan Ibrahim', 'Year' => 2019);
$row4 = array('UID' => 123456789, 'Name' => 'John Smith', 'Year' => 2020);
$arr = array($row1, $row2, $row3, $row4);

echo $arr[2]['Name']."<br><br>";

foreach($arr as $row) {
	// echo "UID: ".$row['UID'].", Name: ".$row['Name'].", Year: ".$row['Year']."<br>";
	echo "UID: {$row['UID']}, Name: {$row['Name']}, Year: {$row['Year']}<br>";
}

?>