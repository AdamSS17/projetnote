<?php

class Database {
    
    private static ?Database $instance = null;
    private PDO $connection; 

    private function __construct() {
        try {
            $this->connection = new PDO('pgsql:host=localhost;port=5432;dbname=hackaton', 'postgres', '12345');
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            $this->connection = new PDO('sqlite:' . __DIR__ . '/../../erp.db');
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->connection->exec('PRAGMA foreign_keys = ON');
        }
    }

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    public function getConnection(): PDO {
        return $this->connection;
    }


    public function query(string $sql, bool $single = true): array {
        $query = $this->connection->query($sql);

        return $single ? $query->fetch(PDO::FETCH_ASSOC) : $query->fetchAll(PDO::FETCH_ASSOC);
    }

    private static function prepare(string $sql, array $datas) {
        $prepare = $this->connection->prepare($sql);
        $prepare->execute($datas);

        return $prepare;
    }

    public function executeQuery(string $sql, array $datas, bool $single = true): array {
        $statement = $this->prepare($sql, $datas);

        return $single ? ($statement->fetch() ?: []) : $statement->fetchAll();
    }

    public function executeUpdate(string $sql, array $datas): int {
        $statement = $this->prepare($sql, $datas);

        return $statement->rowCount();
    }

    public function getAllTable(string $table): array {
        $sql = "SELECT * FROM $table";

        return $this->query($sql, false);
    }

}

    