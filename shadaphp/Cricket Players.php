<html>
<head>
<title>Cricket players</title>
</head>
<body>
<h2>List of Cricket Players</h2>
<?php
$players=array("Sachin Tendulkar", "Virat Kohli", "MS Dhoni", "Rahul Dravid", " Kapil Dev");
echo "<table border='1'>";
echo"<tr>";
echo"<th>SL.NO</th>";
echo"<th>Players Name</th>";
echo"</th>";

for($i=0;$i<count($players);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$players[$i]."</td>";
echo"</tr>";
}
echo"</table>"
?>
</body>
</html>
