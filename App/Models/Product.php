<?php

namespace App\Models;
class Product
{
    public static string $title;
    protected static float $price;
    private static int $stock;

    public static function setPrice(float $price)
    {
        return self::$price = $price;
    }

    public static function getPrice():string
    {
        return "The product's price would be: " . self::$price;
    }

    protected function calculateTax():string
    {
        $tax = self::$price * 0.10;
        return "Taxes: ".self::$title;
    }

    public static function sellingPrice():string
    {
        $tax = self::$price * 0.10;
        $total = self::$price + $tax;
        return "The selling price after taxes is: " . $total;
    }
}