<?php

namespace App\Http\Controllers;
// require_once 'App/Http/Controllers/UserController.php';
class UserController extends Controller

{
    public static function store():string
    {
        return self ::success("The user has been stored successfully");
    }


    public static function destroy($id):string
    {
        return self::success("The id: $id has been deleted");
    }
}