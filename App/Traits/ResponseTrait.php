<?php

namespace App\Traits;

class ResponseTrait
{
    private static int $statusCode;

    public static function json($data):string
    {
        return "data: $data";
    }

    public static function setStatus(int $code):string
    {
        self::$statusCode = $code;
        return "Your status has been set to code: " . $code;
    }

    public static function send():string
    {
        return "The response has been sent with statuse code: " . self::$statusCode;
    }

}