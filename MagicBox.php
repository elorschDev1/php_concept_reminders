<?php
class MagicBox{
    //This __call() method is triggered when you try to access an inaccessible or undefined method
    public function __call($method,$args){
        echo "You tried to call '$method' with arguments.";
        print_r($args);
        echo "<br>";
    }
}
$box=new MagicBox();
$box->open("left",'quickly');
$box->close();
$box->color("Red","Green","Blue");





?>