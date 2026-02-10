<?php

namespace App\Http\Controllers;

class Controller
{
    protected static string $response;

    // Lists all resources
    public static function index(): string
    {
        //here we wrote 'self::$response' firstly to see the result before the function 
        self::$response = "Index action response";
        return self::$response;
    }

    public static function show($id)
    {
        self::$response = "Showing the ID: " . $id;




        

        return self::$response;
    }

    protected static function success($message): string
    {
        self::$response = 'Successfully created' . $message;
        return self::$response;
    }

    public static function successResponse(string $message): string
    {
        return self::success($message);
    }

    protected static function error($message): string
    {
        self::$response = 'ERROR: ' . $message;

        return self::$response;
    }

    public static function errorResponse(string $message): string
    {
        return self::error($message);
    }
}
