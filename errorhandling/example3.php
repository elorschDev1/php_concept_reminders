<?php
function createDBConnection(){
    $host="localhost";
    $username="root";
    $password="";
    $databaseName="favourite_people";
    $charset="utf8mb4";
    $port="3308";
    $dsn="mysql:host=$host;dbname=$databaseName;charset=$charset;port=$port";
    try{
    $pdo=new PDO($dsn,$username,$password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    if($pdo) return "Successfully connected to the database.";
    }catch(PDOException $e){
        die("Connection Failed: " .$e->getMessage());
    } 
}
print(createDBConnection());






?>