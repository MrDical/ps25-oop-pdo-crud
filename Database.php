<?php
class Database {
    private PDO $pdo;

    public function __construct(
        string $host = "localhost",
        string $db = "PS25",
        string $user = "root",
        string $pass = "",
        string $charset = "utf8mb4"
    ) {
        $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";
        $this->pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }

    public function getPdo(): PDO {
        return $this->pdo;
    }
}