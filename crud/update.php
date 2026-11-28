
<?php
 include 'connect.php';
 $id=$_GET['updateid'];
 $sql="SELECT * from crud WHERE id=$id";
 $result=mysqli_query($con,$sql);
 $row=mysqli_fetch_assoc($result);
 $name=$row['name'];
 $email=$row['email'];
 $mobile=$row['mobile'];
 $password=$row['password'];
 
  if( isset($_POST['submit'])){
     $name=$_POST['name'];
     $email=$_POST['email'];
     $mobile=$_POST['mobile'];
     $password=$_POST['password'];

   $sql="UPDATE crud set id=$id,name='$name',
   email='$email',mobile='$mobile',
   password='$password'
   where id=$id";
   
   $result=mysqli_query($con,$sql);
   if($result){
    // echo "updated successfully";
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
         name="name" outocomplete= "off" value=<?php echo $name;?>>
    </div>
    <div class="mb-4">
       <label >Email</label>
       <input type="email" class="form-control"
        placeholder="Enter your email"
         name="email"outocomplete= "off" value=<?php echo $email;?>>
    </div>
    <div class="mb-4">
       <label >Mobile</label>
       <input type="text" class="form-control"
        placeholder="Enter your mobile number"
         name="mobile"outocomplete= "off"value=<?php echo $mobile;?>>
    </div>
    <div class="mb-4">
       <label >password</label>
       <input type="text" class="form-control"
        placeholder="Enter your password"
         name="password"outocomplete= "off"value=<?php echo $password;?>>
    </div>
   
  
   <button type="submit" class="btn btn-primary" name= "submit">Update</button>
  </form>
  </div>  


  </body>
</html>