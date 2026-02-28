<?php
$username = $_POST['username'];
$password = $_POST['password'];

if(!is_dir("Users")) mkdir("Users");

if(file_exists("Users/$username.txt")){
    echo "User already exists";
    exit();
}

file_put_contents("Users/$username.txt", password_hash($password, PASSWORD_DEFAULT));
echo "Success";
?>
