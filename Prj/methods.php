<?php
require_once 'config.php';
include_once 'Semej.php';


// signup method 
function signup($data) {
    $name = validate($data['name']);
    $email = validate($data['email']);
    $mobile= validate($data['mobile']);
    $password = validate($data['password']);
    $passwordConfirm = validate($data['passwordConfirm']);

    if($password !== $passwordConfirm) {
        Semej::set('Error','Error',"Passwords doesn't match");
        header('Location: index.php');die;
    }

    if(checkname($name)) {
        Semej::set('Error','Error',"name Exist!");
        header('Location: index.php');die;
    }

    if(checkEmail($email)) {
        Semej::set('Error','Error',"Email Exist!");
        header('Location: index.php');die;
    }

    $password =($password.SALT);

    $dbs = dbsConnection();
    $sql = "INSERT INTO crud  (name, email,mobile ,password) VALUES ('$name', '$email','$mobile','$password')";

    if(mysqli_query($dbs, $sql)) {
        Semej::set('OK','OK',"Registration was successful! ✅");
        header('Location: index.php');die;
    }else{
        Semej::set('Error','Error',"Signup Failed!");
        header('Location: index.php');die;
    }

}

// validate data
function validate($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}


// database connection
function dbsConnection() {
    $server = DB_SERVER;
    $username = DB_USER;
    $password = DB_PASS;
    $dbName = DB_NAME;

    $connection = mysqli_connect($server, $username, $password, $dbName);

    if(!$connection) {
        die('DBS Connection Error!');
    }

    return $connection;
}

// check username exist
function checkname($name) {
    $username = validate($name);
    $dbs = dbsConnection();
    $sql = "SELECT id FROM crud WHERE name='$name'";
    $result = mysqli_query($dbs, $sql);

    if(mysqli_num_rows($result) > 0) {
        return true;
    }else{
        return false;
    }
}

function checkEmail($email) {
    $email = validate($email);
    $dbs = dbsConnection();
    $sql = "SELECT id FROM crud WHERE email='$email'";
    $result = mysqli_query($dbs, $sql);

    if(mysqli_num_rows($result) > 0) {
        return true;
    }else{
        return false;
    }
}