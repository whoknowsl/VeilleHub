<?php 
class Database{
    public $host='127.0.0.1';
    public $port=3307;
    public $db='veillehub';
    public $user='root';
    public $pass='root';
    public $charset='utf8mb4'; 
    public $option = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];
    public function connecter(){
        $dsn = "mysql:host=$this->host;port=$this->port;dbname=$this->db;charset=$this->charset";
        echo 'working ...';
        return new PDO($dsn,$this->user,$this->pass,$this->option);
    }
}

$pdo = new Database ();
$pdo->connecter();