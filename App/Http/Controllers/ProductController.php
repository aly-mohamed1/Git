<?php
namespace App\Http\Controllers;
class ProductController extends Controller
{
    public static function store():string
    {
        return self::success("All products has been retrieved");
    }

    public static function index():string
    {
        return self::success("Product ctreated successfully");
    }
}
