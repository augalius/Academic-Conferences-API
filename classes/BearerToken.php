<?php

/**
 * 
 * BearerToken class
 * 
 * This class handles the Bearer Token for the authorization
 * 
 * @author Augustas Giedraitis
 */

class BearerToken
{
    private $token;

    public function __construct($token)
    {
        $this->setToken($token);
    }

    private function setToken($token)
    {
        $this->token = base64_decode($token);
    }
    
    public function validateToken()
    {
        $env = require 'env.php';
        if ($this->token !== $env['token']) {
            throw new Exception('Invalid Bearer Token', 401);
        }
    }
}