<?php

/**
 * 
 * ManageContentAward class
 * 
 * This class handles the manage_content_award endpoint
 * 
 * @author Augustas Giedraitis
 */

class ManageContentAward extends Endpoint
{
    protected function post()
    {
        $db = new Database('db/chi2023.sqlite');
        
        $requestBody = file_get_contents('php://input');
        $requestBody = json_decode($requestBody, true);
        // checks if the request body is empty or if the content_id and award_id are not set
        if ($requestBody === null || !isset($requestBody['content_id']) || !isset($requestBody['award_id'])) {
            throw new Exception("content_id and award_id are required", 400);
        }

        // checks if the content_id exists in the database
        $checkContent = 'SELECT * FROM content WHERE id = :content_id';
        if (empty($db->executeSQL($checkContent, ['content_id' => $requestBody['content_id']]))){
            throw new Exception('content_id not found', 404);
        }

        // checks if the award_id exists in the database
        $checkAward = 'SELECT * FROM award WHERE id = :award_id';
        if (empty($db->executeSQL($checkAward, ['award_id' => $requestBody['award_id']]))){
            throw new Exception('award_id not found', 404);
        }
        
        // checks if the content already has an award
        $checkCount = 'SELECT COUNT(*) as count FROM content_has_award WHERE content = :content_id';
        $params['content_id'] = $requestBody['content_id'];
        if ($db->executeSQL($checkCount, $params)[0]['count'] > 0) {
            throw new Exception('Content already has an award', 400);
        }
        
        $sql = 'INSERT INTO content_has_award (content, award) VALUES (:content_id, :award_id)';
        $params['award_id'] = $requestBody['award_id'];
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }

    protected function delete()
    {
        $db = new Database('db/chi2023.sqlite');
        $_lowerGET = array_change_key_case($_GET, CASE_LOWER);
        // checks if content_id is set
        if (!isset($_lowerGET['content_id'])) {
            throw new Exception("content_id is required", 400);
        }

        // checks if the content_id exists in the database
        $checkContent = 'SELECT * FROM content WHERE id = :content_id';
        if (empty($db->executeSQL($checkContent, ['content_id' => $_lowerGET['content_id']]))){
            throw new Exception('content_id not found', 404);
        }

        // checks if the content has an award
        $checkAward = 'SELECT * FROM content_has_award WHERE content = :content_id';
        if (empty($db->executeSQL($checkAward, ['content_id' => $_lowerGET['content_id']]))){
            throw new Exception('Content does not have an award', 404);
        }
        
        $sql = 'DELETE FROM content_has_award WHERE content = :content_id';
        $params['content_id'] = $_lowerGET['content_id'];
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
}