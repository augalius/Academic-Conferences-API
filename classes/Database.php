<?php

/**
 * 
 * Database class
 * 
 * This class is handles the database connection and queries
 * 
 * @author Augustas Giedraitis
 */

class Database
{
    private $connection;
    
    public function __construct($dbName)
    {
        $this->setConnection($dbName);
    }

    private function setConnection($dbName) 
    {
        $this->connection = new PDO('sqlite:'.$dbName);
        $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function executeSQL($sql, $params = [])
    {
        $stmt = $this->connection->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}