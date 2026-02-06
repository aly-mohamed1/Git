<?php

namespace App\Models;

class User extends Model
{
    protected static string $table = " user";
    public static string $name;
    protected static string $email;
    private static string $password;

public static function setPassword(string $password): string
{
    self::$password = password_hash($password, PASSWORD_DEFAULT);
    return "Your password has been set";
}
    public static function getPassword(): string
    {
        if (!isset(self::$password)){
            return "You didn't set the password";
        }

        return "User password is: ". self::$password;
    }

    public static function setEmail(string $email): string
    {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            return "Invalid email format";
        }

        self::$email = $email;
        return "Your email has been set";
    }

    public static function getEmail():string
    {
        return "Your Email is: ". self::$email; 
    }

}