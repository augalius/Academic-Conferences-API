<?php

/**
 * Response class
 * 
 * This class handles the response headers and output
 * 
 * @author Augustas Giedraitis
 */

class Response
{
    public function __construct() {		
        $this->outputHeaders();
    }

    public function outputHeaders(){
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PATCH, DELETE, OPTIONS');
    }

    public function outputJSON($data){
        echo json_encode($data);
    }
}