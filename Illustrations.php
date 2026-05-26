<?php
class Illustrations{
    public static function illustrationMethod(){
        return "This is a static illustration method";
    }
    public static $illustratorProp;
    public function __construct(){
      self::$illustratorProp="Static property";  
    }
}
echo Illustrations::illustrationMethod();
echo Illustrations::$illustratorProp;

?>