
<html>
<body>
<head>
<title>electricity bill</title>
</head>
<h1>ELECTRICITY BILL</h1>
<table border=1>
<tr>
  <th>CONSUMER UNITS</th>
  <th>CHARGE</th>                                                                                                                                                                                                                                                
</tr>
<tr>
  <th>0-100</th>
  <th>1.05</th>
</tr>
<tr>
  <th>101-200</th>
  <th>2.50</th>
</tr>
<tr>
  <th>201-300</th>
  <th>4.00</th>
</tr>
<tr>
  <th>ABOVE 300</th>
  <th>5.00</th>
</tr>
</table>

<form method="post" >
       Enter Name:
        <input type="text" name="name">      
       Enter Unit:
        <input type="number" name="units" >
<input type="submit" name="calculate" value="calculate" ><br><br>

</form>
</body>
</html>

<?php
if(isset($_POST["calculate"]))
{
            $name=$_POST["name"];
            $units=$_POST["units"];
if($units<=100)
   {
      $bill=100*1.50;
    }
elseif($units<=200)
   {
      $bill=($units-100) *2.50 + 100 * 1.50;
   }

elseif($units<=300)
    {
      $bill=($units-200)*4.00 + 100 * 1.50 + 100 * 2.50;
    }
else
   {
    $bill=($units-200)*5.00 + 100 * 1.50 + 100 * 2.50 + 100 * 4.00;
   }
echo "<h3>Electricity Bill Details</h3>";
echo "Name:$name<br>";
echo "total units:$units<br>";
echo "Electricity Bill:Rs. $bill";
}
?>
</body>
</html>
