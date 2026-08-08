<?php

$row1 = array('UID' => 123456789, 'Name' => 'John Smith', 'Year' => 2018);
$row2 = array('UID' => 111222333, 'Name' => 'Cyrus Saadat', 'Year' => 2020);
$row3 = array('UID' => 444555666, 'Name' => 'Hassan Ibrahim', 'Year' => 2019);
$row4 = array('UID' => 123456789, 'Name' => 'John Smith', 'Year' => 2020);
$arr = array($row1, $row2, $row3, $row4);

?>
<!DOCTYPE html>
<html>
<head>
	<title>My first PHP page</title>
</head>
<body>
	<!-- Method 1 -->
	<table>
		<tr>
			<th>UID</th>
			<th>Name</th>
			<th>Year</th>
		</tr>

		<?php 
		foreach ($arr as $row) {
			echo "<tr>";
			echo "<td>".$row['UID']."</td>";
			echo "<td>".$row['Name']."</td>";
			echo "<td>".$row['Year']."</td>";
			echo "</tr>";
		}
		?>

	</table>
	<br><br><br>
	<!-- Method 2 -->
	<table>
		<tr>
			<th>UID</th>
			<th>Name</th>
			<th>Year</th>
		</tr>

		<?php foreach($arr as $row) { ?>
		<tr>
			<td><?php echo $row['UID']; ?></td>
			<td><?php echo $row['Name']; ?></td>
			<td><?php echo $row['Year']; ?></td>
		</tr>


		<?php } ?>
	</table>

</body>
</html>