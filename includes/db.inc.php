<?php

$servername="localhost";
$dbname="employees";
$username="root";
$password="";

try{
    $conn= new mysqli($servername,$username,$password,$dbname);  

}catch(Exception $e){
    die("Connection failed: ".$e->getMessage());
}