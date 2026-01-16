<?php

/**
 * ExceptionHandler class
 * 
 * This class handles exceptions
 * 
 * @author Augustas Giedraitis
 */

abstract class ExceptionHandler
{
    public static function register()
    {
        set_exception_handler(array(__CLASS__, 'handleException'));
    }
 
    public static function handleException($exception)
    {
        http_response_code(500);
        $output['exception'] = $exception->getMessage();
        $output['code'] = $exception->getCode();
        $output['file'] = $exception->getFile();
        $output['line'] = $exception->getLine();
        echo json_encode($output);
        exit();
    }
}