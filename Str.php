<?php
class Str{
    public static $methods=[
        "upper"=>'strtoupper',
        "lower"=>'strtolower',
        "len"=>'strlen'
    ];
    public static $developerName="Edgar Lorsch";
    public static $developerAge=23;
    public static function __callStatic($method,$parameters){
        if(!array_key_exists($method,self::$methods)){
            throw new Exception("The $method is not supported.");
        }
        return call_user_func_array(self::$methods[$method],$parameters);  
    }
    public static function developerInformation(){
        return "Hello I am ". self::$developerName. " and I am  ".self::$developerAge ."years old";
    }
}

//echo Str::lower("Hello") . "<br>";
//echo Str::upper("Hello") ."<br>";
//echo Str::len("Hello") ."<br>";
echo Str::fly("Hello Huck");
//echo Str::$developerName;//Since $developerName is a static property, I will access it via the spaceship operator, since I am accesing it outside the class
//echo Str::developerInformation();




?>