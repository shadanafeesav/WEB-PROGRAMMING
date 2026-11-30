<html>
<body>
<table border=1>
<tr>
  <th>ATTENDANCE PERCENTAGE</th>
  <th>SCORE</th>
</tr>
<tr>
  <th>91-100</th>
  <th>8</th>
</tr>
<tr>
  <th>87-90</th>
  <th>7</th>
</tr>
<tr>
  <th>83-86</th>
  <th>5</th>
</tr>
<tr>
  <th>79-82</th>
  <th>3</th>
</tr>
<tr>
  <th>75-78</th>
  <th>1</th>
</tr>
</table>

<form method="post" action="">
Nmae:<input name="name">
Percentage:<input name="percentage">
<button type="submit">Send</button>
</form>

<?php
if($_SERVER['REQUEST_METHOD']=='POST')
{
$name=$_POST['name']??"";
$attper=(int)($_POST['percentage']??0);
echo "Name:".$name;
if($attper>=91)
{
echo"<br>".$attper."=Attendance mark 8 marks";
}
elseif($attper>=87 && $attper<=91)
{
echo"<br>".$attper."=Attendance mark 7 marks";
}

elseif($attper>=83 && $attper<=86)
{
echo"<br>".$attper."=Attendance mark 5 marks";
}

elseif($attper>=79 && $attper<=82)
{
echo"<br>".$attper."=Attendance mark 3 marks";
}

elseif($attper>=75 && $attper<=78)
{
echo"<br>".$attper."=Attendance mark 1 marks";
}

else
{
echo"<br>".$attper."=Pay condonation";
}
}
?>
</body>
</html>
