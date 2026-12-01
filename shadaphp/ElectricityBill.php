
<html>
<body>
<h1>ELECTRICITY BILL</h1>
<table border=1>
<tr>
  <th>Unit Range</th>
  <th>Rate per Unit</th>                                                                                                                                                                                                                                                
</tr>
<tr>
  <th>Above 300 Units</th>
  <th>$5.00</th>
</tr>
<tr>
  <th>201-300 Units</th>
  <th>$4.00</th>
</tr>
<tr>
  <th>101-200 Units</th>
  <th>$2.50</th>
</tr>
<tr>
  <th>Up to 100 Units</th>
  <th>$1.50</th>
</tr>
</table>

<form method="post" action="">
Name:<input name="name">
Consumer Unit:<input name="cu">
<button type="submit">Calculate</button>
</form>

<?php
{
$name=$_POST['name']??"";
$cu=(int)($_POST['cu']??0);
if($cu<=100)
{
$bill=100*1.50;
}
elseif($cu<=200)
{
$bill=150+($cu-100)*2.50;
}

elseif($cu<=300)
{
$bill=150+(100*2.5)+(($cu-200)*4.00;
}
else
{
$bill=150+(100*2.5)+(100*4.00)+(($cu-300)*5.00;
}
echo"<h3>Electricity Bill Details</h3>";
echo"<br>Electricity Bill:Rs. $bill";
}
?>
</body>
</html>
