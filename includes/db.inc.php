<?php

$servername="localhost";
$dbname="employees";
$username="root";
$password="";

try{
    $conn= new mysqli($servername,$username,$password,$dbname);
    session_start();  

}catch(Exception $e){
    die("Connection failed: ".$e->getMessage());
}