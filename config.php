<?php

$host="localhost";
$db="terminal_pos";
$user="root";
$pass="";

try{

$pdo=new PDO(

"mysql:host=$host;dbname=$db;charset=utf8",

$user,

$pass

);

$pdo->setAttribute(

PDO::ATTR_ERRMODE,

PDO::ERRMODE_EXCEPTION

);

}catch(Exception $e){

die($e->getMessage());

}
