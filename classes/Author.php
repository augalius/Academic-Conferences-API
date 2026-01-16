<?php

/**
 * Author endpoint
 * 
 * This class handles the author endpoint
 * 
 * @author Augustas Giedraitis
 */

class Author extends Endpoint
{
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');

        $sql = 'SELECT author.id as author_id, author.name FROM author';
        $params = [];
        $_lowerGET = array_change_key_case($_GET, CASE_LOWER);

        foreach ($_lowerGET as $key => $value) {
            //checks if the parameters are valid
            if (!in_array($key, ['content_id', 'author_id', 'search', 'page'])) {
                throw new Exception("Invalid parameter: $key", 400);
            }
        }
        
        //checks if author_id is set
        if (isset($_lowerGET['author_id'])){
            //checks if author_id is a number
            if (!is_numeric($_lowerGET['author_id'])) {
                throw new Exception('author_id should be a number', 400);
            }
            //checks if content_id is also set
            if (isset($_lowerGET['content_id'])) {
                //checks if content_id is a number
                if (!is_numeric($_lowerGET['content_id'])) {
                    throw new Exception('content_id should be a number', 400);
                }
                $sql .= ' JOIN content_has_author on author.id = content_has_author.author
                    WHERE author.id = :author_id AND content_has_author.content = :content_id';
                $params[':content_id'] = $_lowerGET['content_id'];
            }
            else {
                $sql .= ' WHERE author.id = :author_id';
            }
            $params[':author_id'] = $_lowerGET['author_id'];
        }
        //checks if only content_id is set
        else if (isset($_lowerGET['content_id'])){
            //checks if content_id is a number
            if (!is_numeric($_lowerGET['content_id'])) {
                throw new Exception('content_id should be a number', 400);
            }
            $sql .= ' JOIN content_has_author on author.id = content_has_author.author
                WHERE content_has_author.content = :content_id';
            $params[':content_id'] = $_lowerGET['content_id'];
        }

        //checks if search is set
        if (isset($_lowerGET['search'])){
            //checks if search is a string
            if (!is_string($_lowerGET['search'])) {
                throw new Exception('search should be a string', 400);
            }
            //checks if author_id or content_id is set
            if (isset($_lowerGET['author_id']) || isset($_lowerGET['content_id'])) {
               $sql .= ' AND';
            }
            else {
                $sql .= ' WHERE';
            }
            $sql .= ' LOWER(author.name) LIKE LOWER(:search)';
            $params[':search'] = '%'.$_lowerGET['search'].'%';
        }
        //checks if page is set
        if (isset($_lowerGET['page'])) {
            //checks if page is a positive integer
            if (!filter_var($_lowerGET['page'], FILTER_VALIDATE_INT) || $_lowerGET['page'] <= 0) {
                throw new Exception('page should be a positive integer', 400);
            }
            $limit = 10;
            $offset = ($_lowerGET['page'] - 1) * $limit;
            $sql .= ' LIMIT :limit OFFSET :offset';
            $params[':limit'] = $limit;
            $params[':offset'] = $offset;
        }
        $data = $db->executeSQL($sql, $params);
        $this->setData($data);
    }
}