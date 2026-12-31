<?php 
class Database{
    private $host='127.0.0.1';
    private $port=3307;
    private $db='veillehub';
    private $user='root';
    private $pass='root';
    private $charset='utf8mb4'; 
    private $option = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    public function connecter() :PDO {
        $dsn = "mysql:host=$this->host;port=$this->port;dbname=$this->db;charset=$this->charset";
        return new PDO($dsn,$this->user,$this->pass,$this->option);
    }
}