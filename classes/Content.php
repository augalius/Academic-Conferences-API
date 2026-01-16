<?php

/**
 * Class Content
 * 
 * This class handles the content endpoint
 * 
 * @author Augustas Giedraitis
 */

class Content extends Endpoint
{
    protected function get()
    {
        $db = new Database('db/chi2023.sqlite');

        $sql = 'SELECT content.id as content_id, content.title,
            content.abstract, content.doi_link, content.preview_video,
            type.name as type, award.name as award FROM content
            JOIN type on content.type = type.id
            LEFT JOIN content_has_award on content.id = content_has_award.content
            LEFT JOIN award on content_has_award.award = award.id';
        $params = [];
        $_lowerGET = array_change_key_case($_GET, CASE_LOWER);

        foreach ($_GET as $key => $value) {
            //checks if the parameters are valid
            if (!in_array($key, ['content_id', 'author_id', 'search', 'page'])) {
                throw new Exception("Invalid parameter: $key", 400);
            }
        }

        //checks if content_id is set
        if (isset($_lowerGET['content_id'])){
            //checks if content_id is a number
            if (!is_numeric($_lowerGET['content_id'])) {
                throw new Exception('content_id should be a number', 400);
            }
            //checks if author_id is also set
            if (isset($_lowerGET['author_id'])) {
                //checks if author_id is a number
                if (!is_numeric($_lowerGET['author_id'])) {
                    throw new Exception('author_id should be a number', 400);
                }
                $sql .= ' JOIN content_has_author on content.id = content_has_author.content
                    WHERE content.id = :content_id AND content_has_author.author = :author_id';
                $params[':author_id'] = $_lowerGET['author_id'];
            }
            else {
                $sql .= ' WHERE content.id = :content_id';
            }
            $params[':content_id'] = $_lowerGET['content_id'];
        }
        // checks if only author_id is set
        else if (isset($_lowerGET['author_id'])){
            //checks if author_id is a number
            if (!is_numeric($_lowerGET['author_id'])) {
                throw new Exception('author_id should be a number', 400);
            }
            $sql .= ' JOIN content_has_author on content.id = content_has_author.content
                WHERE content_has_author.author = :author_id';
            $params[':author_id'] = $_lowerGET['author_id'];
        }
        // checks if search is set
        if (isset($_lowerGET['search'])) {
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
            $sql .= ' (LOWER(content.title) LIKE LOWER(:search) OR
            LOWER(content.abstract) LIKE LOWER(:search))';
            $params[':search'] = '%'.$_lowerGET['search'].'%';
        }
        // checks if page is set
        if (isset($_lowerGET['page'])) {
            // checks if page is a positive integer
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