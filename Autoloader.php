<?php

/**
 * 
 * Autoloader class
 * 
 * This class is responsible for autoloading classes
 * 
 * @author Augustas Giedraitis
 */

abstract class Autoloader
{
    public static function autoload($class)
    {
        $file = 'classes/' . $class . '.php';
        if (file_exists($file)) {
            require $file;
        } 
        else {
            throw new Exception("Error: Class file for $class not found!", 500);
        }
    }
}
