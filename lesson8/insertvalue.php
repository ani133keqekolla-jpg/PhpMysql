<?php
try{
$pdo=new PDO("mysql:host=$host,dbname=db",$user"root","");

$username="jack";

$password=password_hash("mypassword",PASSWORD_DEFAULT);
$sql="INSERT INTO user(username,password)VALUES('$username','$password)";
$pdo->excec($sql);

echo"record created";
}catch{
    $e->getmessage();
}


?>