<?php 

$arrAssoc = array("fName" => "John", "lName" => "Smith", "age" => 25);
// getting value "Smith"
echo $arrAssoc['lName']."<br>";

foreach($arrAssoc as $key => $value) {
	echo "{$key}: {$value}<br>";
}

?>