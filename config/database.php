<?php 
$host='127.0.0.1';
$port=3307;
$db='veillehub';
$user='root';
$pass='root';
$charset='utf8mb4';
try{
    $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";
$option = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
$pdo = new PDO($dsn,$user,$pass,$option);
}catch(PDOException $e){
    die( "Connection failed: ".$e->getMessage());
};