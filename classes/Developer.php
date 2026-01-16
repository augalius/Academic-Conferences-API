<?php

/**
 * Developer class
 * 
 * This class handles the developer endpoint
 * 
 * @author Augustas Giedraitis
 */
class Developer extends Endpoint
{
    private string $studentID = 'w24059111';
    private string $name = 'Augustas Giedraitis';

    public function get()
    {
        http_response_code(200);
        $data['student_id'] = $this->studentID;
        $data['name'] = $this->name;
        $this->setData($data);
    }
 
}