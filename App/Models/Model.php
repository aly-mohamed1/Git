<?php

namespace App\Models;

class Model
{
    protected static string $table;
    protected int $id;
    private bool $exists = false;

    // 'beforeSave()' this function is made for doing some checks 
    // then using it in save function to make some customized validation before saving
    protected static function beforeSave(): string
    {
        return "Running before save";
    }

    public static function save(): string
    {
        self::beforeSave();
        return "Saving all records to the table" . static::$table;
    }

    public static function delete(): string
    {
        return "Deleting all records from the table" . static::$table;
    }

    public static function all(): string
    {
        return "Fetch all data to the table" . static::$table;
    }

    private static function touch(): string
    {
        return "Updating timestamp by using 'touch()'";


        
    }
}
