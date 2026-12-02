<!DOCTYPE html>
<html>
<head>
<title>Student registration form</title>
</head>
<body bgcolor="pink">
<center>
<h1>STUDENT REGISTRATION FORM</h1>
  <form method="POST" action="">
     <label>Name:</label>
     <input type="text" name="name" maxlenght="30" minlength="3" required>
     <br><br>

     <label>Email:</label>
     <input type="email" name="email"  required>
     <br><br>


     <label>Password:</label>
     <input type="password" name="password" required>
     <br><br>
     
     <label>Confirm Password:</label>
     <input type="password" name="confirm" required>
     <br><br>

     <label>Age:</label>
     <input type="number" name="age" min=1 max=120 required>
     <br><br>

     <label>Phone:</label>
     <input type="tel" name="phone" maxlength="10" pattern="[0-9]{10}" required>
     <br><br>

<button type="submit" name="submit" 
style="background-color:green; color:white; padding:10px 20px;border:none;" >Register</button>
<button type="reset"  
style="background-color:red; color:white; padding:10px 20px;border:none;" >Clear</button>
</form>

<?php
 if(isset($_POST['submit']))
{     
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];
    $age=$_POST['age'];
    $phone=$_POST['phone'];
   if(empty($name) || empty($email) || empty($password) || empty($confirm ) || empty($age) || empty($phone))
   {
      echo "All fields are required";

   }
elseif(!preg_match("/^[a-zA-Z]{3,30}$/",$name))
{
   echo "Name must be contain only letters(3-30 characters)";
}
   
elseif(!filter_var($email,FILTER_VALIDATE_EMAIL))
   {
        echo "Invalid email address";
   }
elseif(strlen($password)<6)
   {
        echo "password must contain atleast 6 characters";
   }
elseif($password!=$confirm)
    {
         echo "password do not match";
    }
elseif(!preg_match("/^[0-9]+$/",$age))
    {
        echo "Age must contain only numbers";
     }
elseif(!preg_match("/^[0-9]{10}$/",$phone))
   {
        echo "enter a valid 10-digit phone number";
   }
else
   {
        echo "Register Successfully!";
   }
}
?>
</center>
</body>
</html>
        