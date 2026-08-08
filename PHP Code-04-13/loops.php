<?php 
// 1D array loops
$arr = array(1,3,5,7);

foreach($arr as $e) {
	echo "{$e} ";
}

echo "<br><br>";

// 2D array loops
$arr2d = array(array(1,2,3),array(4,5,6, 10, 11),array(7,8,9));
foreach($arr2d as $arr1d) {
	foreach($arr1d as $e) {
		echo "{$e} ";
	}
	echo "<br>";
}


?>