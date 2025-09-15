<?php

//$conn = mysqli_connect('localhost','root','','shopdb') or die('connection failed');







/*
$conn = mysqli_connect("localhost", "root", "", "shopdb");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
    */





    
    $host = "localhost";     
    $user = "root";          
    $password = "";          
    $database = "shopdb"; 
    
    $conn = mysqli_connect($host, $user, $password, $database);
    
    // Check connection
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    
    






?>