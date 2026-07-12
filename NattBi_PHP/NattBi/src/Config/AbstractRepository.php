<?php

namespace App\Config;

abstract class AbstractRepository
{
    protected string $tableName;
    protected string $className;
    private ?\PDO $pdo = null;

    protected function __construct()
    {
    }

    public function getConnection(): \PDO
    {
        try {
            if ($this->pdo === null) {
                $driver = getenv('NATTBI_DB_DRIVER') ?: 'pgsql';
                $host = getenv('NATTBI_DB_HOST') ?: 'localhost';
                $port = getenv('NATTBI_DB_PORT') ?: '5432';
                $database = getenv('NATTBI_DB_NAME') ?: 'NattBi';
                $user = getenv('NATTBI_DB_USER') ?: 'postgres';
                $password = getenv('NATTBI_DB_PASSWORD') ?: '27400005';

                $this->pdo = new \PDO(
                    "{$driver}:host={$host};port={$port};dbname={$database}",
                    $user,
                    $password
                );
                $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

            }
        } catch (\Throwable $e) {
            echo "Erreur de connexion : " . $e->getMessage();
        }
        return $this->pdo;
    }

    public function closeConnection(): void
    {
        $this->pdo = null;
    }

    public function selectAll(): array
    {
        $pdo = $this->getConnection();
        $cursor = $pdo->query("select * from {$this->tableName}");
        $result = $cursor->fetchAll(\PDO::FETCH_CLASS, $this->className);
        $this->closeConnection();
        return $result;
    }

   
}
