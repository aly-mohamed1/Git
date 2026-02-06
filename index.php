<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Http\Controllers\Controller;

echo Controller::index() . "<br>";
echo "<hr>";
echo Controller::show(5) . "<br>";
echo "<hr>";
echo Controller::successResponse("the product has been created") . "<br>";
echo "<hr>";
echo Controller::errorResponse("something went wrong");
echo "<hr>";
echo "<hr>";

use App\Http\Controllers\ProductController;

echo ProductController::store() . "<br>";
echo "<hr>";
echo ProductController::index() . "<br>";
echo "<hr>";
echo "<hr>";

use App\Http\Controllers\UserController;

echo UserController::store();
echo "<hr>";
echo UserController::destroy(50);
echo "<hr>";
echo "<hr>";

use App\Models\User;

echo User::save() . "<br>";
echo "<hr>";
echo User::setPassword(45687891) . "<br>";
echo "<hr>";
echo User::getPassword() . "<br>";
echo "<hr>";
echo User::setEmail("alimohamed0727@gmail.com") . "<br>";
echo "<hr>";
echo User::getEmail() . "<br>";
echo "<hr>";
echo "<hr>";

use App\Models\Product;

echo Product::setPrice(10000) . "<br>";
echo "<hr>";
echo Product::getPrice(10000) . "<br>";
echo "<hr>";
echo Product::sellingPrice(10000) . "<br>";
echo "<hr>";
echo "<hr>";

use App\Traits\ResponseTrait;

echo ResponseTrait::json("The data has been completed") . "<br>";
echo "<hr>";
echo ResponseTrait::setStatus(321145879) . "<br>";
echo "<hr>";
echo ResponseTrait::send() . "<br>";
