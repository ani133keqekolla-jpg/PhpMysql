<?php
$host="localhost";
$db="db";
$user="root";
$pass="";

try{
$pdo=new PDO("mysql:host=$host:dbname=$db",$user,$pass);
$sql="CREATE TABLE users(id(INT(6) NOT NULL AUTO_INCREMENT PRIMARY KEY,
username VARCHAR(50) NOT NULL ,
password VARCHAR(60) NOT NULL )";

$pdo->excec($sql);
echo "table created";
}catch(Exception $e){
echo "error ". $e->getmessage();
}


