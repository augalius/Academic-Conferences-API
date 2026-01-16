<?php

require 'Autoloader.php';
require 'ExceptionHandler.php';
spl_autoload_register('Autoloader::autoload');
ExceptionHandler::register();

$response = new Response();
$response->outputHeaders();

function getBearerToken() {
    $headers = getallheaders();
    if (array_key_exists('Authorization', $headers)) {
        $authorizationHeader = $headers['Authorization'];
    } elseif (array_key_exists('authorization', $headers)) {
        $authorizationHeader = $headers['authorization'];
    } else {
        throw new Exception("Authorization header not found", 401);
    }
    
    if (substr($authorizationHeader, 0, 7) != 'Bearer ') {
        throw new Exception("Invalid Authorization header", 401);
    }
    
    return trim(substr($authorizationHeader, 7));  
}

try {
    $token = getBearerToken();
    if (!$token) {
        throw new Exception("No token provided", 401);
    }

    $apiKey = new BearerToken($token);
    $apiKey->validateToken();

    $url = strtolower(parse_url($_SERVER['REQUEST_URI'])['path']);
    switch ($url)
    {
        case '/kv5035/coursework/part1/developer':
            $endpoint = new Developer();
            break;
        case '/kv5035/coursework/part1/author':
            $endpoint = new Author();
            break;
        case '/kv5035/coursework/part1/content':
            $endpoint = new Content();
            break;
        case '/kv5035/coursework/part1/award':
            $endpoint = new Award();
            break;
        case '/kv5035/coursework/part1/manage_content_award':
            $endpoint = new ManageContentAward();
            break;
        default:
            throw new Exception("Endpoint not found", 404);
    }

    $data = $endpoint->getData();

} catch (Exception $exception) {

    switch ($exception->getCode()) 
    {
        case 400:
            http_response_code(400);
            $data = "Bad request: " . $exception->getMessage();
            break;
        case 401:
            http_response_code(401);
            $data = "Unauthorized: " . $exception->getMessage();
            break;
        case 403:
            http_response_code(403);
            $data = "Forbidden: " . $exception->getMessage();
            break;
        case 404:
            http_response_code(404);
            $data = "Not found: " . $exception->getMessage();
            break;
        case 405:
            http_response_code(405);
            $data = "Method not allowed: " . $exception->getMessage();
            break;
        default:
            throw new Exception("Unknown error", 500);
    }
}

echo json_encode($data);