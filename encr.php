<?php
$password =$_POST["password"];
$hashed_password = password_hash($password,PASSWORD_BCRYPT);
echo $password . "<br>" . $hashed_password;
echo "<br>";
if(isset($_POST["verfiy"])){
    if (password_verify($password,$hashed_password)){
        echo "match";
        }else{
            echo "nomatch";
        }}