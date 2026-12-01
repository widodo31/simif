<?php
declare(strict_types=1);

class Database{
    private string $host = 'db';
    private string $username = 'root';
    private string $password = 'root';
    private string $database = 'db_simif';

    protected mysqli $conn;

    public function __construct(){
        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );
        $this->conn->set_charset('utf8mb4');
    }
}