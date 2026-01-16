<?php

/**
 * Award class
 * 
 * This class handles the award endpoint
 * 
 * @author Augustas Giedraitis
 */

class Award extends Endpoint
{
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');

        $sql = 'SELECT id as award_id, name FROM award';
        $data = $db->executeSQL($sql);
        $this->setData($data);
    }

    protected function post()
    {
        $db = new Database('db/chi2023.sqlite');

        $requestBody = file_get_contents('php://input');
        $requestBody = json_decode($requestBody, true);
        // checks if the request body is empty or if the name is not set
        if ($requestBody === null || !isset($requestBody['name'])) {
            throw new Exception("name is required", 400);
        }

        $sql = 'SELECT COUNT(*) as count FROM award WHERE name = :name';
        $params['name'] = $requestBody['name'];
        $result = $db->executeSQL($sql, $params);

        // checks if the award name is unique
        if ($result[0]['count'] > 0) {
            throw new Exception("Award name must be unique", 400);
        }

        $sql = 'INSERT INTO award (name) VALUES (:name)';
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }

    protected function patch()
    {
        $db = new Database('db/chi2023.sqlite');

        $requestBody = file_get_contents('php://input');
        $requestBody = json_decode($requestBody, true);
        // checks if the request body is empty or if the name and award_id are not set
        if ($requestBody === null || !isset($requestBody['name']) || !isset($requestBody['award_id'])) {
            throw new Exception("name and award_id are required", 400);
        }

        $sql = 'SELECT COUNT(*) as count FROM award WHERE name = :name AND id != :award_id';
        $params['name'] = $requestBody['name'];
        $params['award_id'] = $requestBody['award_id'];
        $result = $db->executeSQL($sql, $params);

        // checks if the award name is unique
        if ($result[0]['count'] > 0) {
            throw new Exception("Award name must be unique", 400);
        }

        $sql = 'UPDATE award SET name = :name WHERE id = :award_id';
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }

    protected function delete()
    {
        $db = new Database('db/chi2023.sqlite');
        $_lowerGET = array_change_key_case($_GET, CASE_LOWER);
        // checks if the award_id is set
        if (!isset($_lowerGET['award_id'])) {
            throw new Exception("award_id is required", 400);
        }

        $params['award_id'] = $_lowerGET['award_id'];
        $sql = 'SELECT COUNT(*) as count FROM award WHERE id = :award_id';
        $result = $db->executeSQL($sql, $params);

        // checks if the award_id exists
        if ($result[0]['count'] == 0) {
            throw new Exception("Award ID does not exist", 404);
        }

        $sql = 'DELETE FROM award WHERE id = :award_id';
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
}