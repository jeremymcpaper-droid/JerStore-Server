<?php
$username = $_POST['username'];
$password = $_POST['password'];

if(!file_exists("Users/$username.txt")){
    echo "No user";
    exit();
}

$hash = file_get_contents("Users/$username.txt");
if(password_verify($password, $hash)){
    echo "Success";
} else {
    echo "Wrong password";
}
?>
