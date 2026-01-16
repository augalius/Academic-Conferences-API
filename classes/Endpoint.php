<?php

/**
 * 
 * Endpoint class
 * 
 * This class is the parent class for all endpoints
 * 
 * @author Augustas Giedraitis
 */

class Endpoint
{
    private $data;

    public function __construct()
    {
        switch ($_SERVER['REQUEST_METHOD']) {
            case 'GET':
                $this->get();
                break;
            case 'POST':
                $this->post();
                break;
            case 'PATCH':
                $this->patch();
                break;
            case 'DELETE':
                $this->delete();
                break;
            case 'OPTIONS':
                $this->options();
                http_response_code(204);
                break;
            default:
                http_response_code(405);
                $this->setData("method not allowed");
                break;
        }
    }

    protected function setData($data)
    {
        $this->data = $data;
    }

    public function getData()
    {
        return $this->data;
    }

    protected function get()
    {
        throw new Exception("GET method not allowed", 405);
    }

    protected function post()
    {
        throw new Exception("POST method not allowed", 405);
    }

    protected function patch()
    {
        throw new Exception("PATCH method not allowed", 405);
    }

    protected function delete()
    {
        throw new Exception("DELETE method not allowed", 405);
    }

    private function options()
    {
        $response = new Response();
        return $response->outputHeaders();
    }
    
}