
<?php
 include 'connect.php';
  if( isset($_POST['submit'])){
     $name=$_POST['name'];
     $email=$_POST['email'];
     $mobile=$_POST['mobile'];
     $password=$_POST['password'];

   $sql="INSERT INTO crud(name,email,mobile,password)
   VALUES('$name','$email','$mobile','$password')";
   $result=mysqli_query($con,$sql);
   if($result){
     //echo "Data inserted successfully";
     header('location:display.php');
      }else{
         die(mysqli_error($con));
        } 
  } 
?>




<!doctype html>
<html lang="en">
  <head>
  <link rel="stylesheet"   href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css">
  </head>
  <body>
  <div class="container">
  <form method="post">
    <div class="mb-4">
       <label >name</label>
       <input type="text" class="form-control"
        placeholder="Enter your name"
         name="name" outocomplete= "off">
    </div>
    <div class="mb-4">
       <label >Email</label>
       <input type="email" class="form-control"
        placeholder="Enter your email"
         name="email"outocomplete= "off">
    </div>
    <div class="mb-4">
       <label >Mobile</label>
       <input type="text" class="form-control"
        placeholder="Enter your mobile number"
         name="mobile"outocomplete= "off">
    </div>
    <div class="mb-4">
       <label >password</label>
       <input type="text" class="form-control"
        placeholder="Enter your password"
         name="password"outocomplete= "off">
    </div>
   
  
   <button type="submit" class="btn btn-primary" name= "submit">Submit</button>
  </form>
  </div>  


  </body>
</html>