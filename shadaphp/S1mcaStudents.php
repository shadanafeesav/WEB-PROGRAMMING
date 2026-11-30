<html>
<head>
<title>Student Details</title>
</head>
<body>
<h2>List of S1MCA Students</h2>
<?php
$students=array("SHADA NAFEESA","AYSHA SAFA","NESA MARIYAM","FATHIMA HAMNA","LIYA FATHIMA","AYISHA HAMEEMA");
echo "<table border='1'>";
echo"<tr>";
echo"<th>SL.NO</th>";
echo"<th>Student Name</th>";
echo"</th>";

for($i=0;$i<count($students);$i++)
{
echo"<tr>";
echo"<td>".($i+1)."</td>";
echo"<td>".$students[$i]."</td>";
echo"</tr>";
}
echo"</table>"
?>
</body>
</html>
