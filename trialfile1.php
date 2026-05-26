<?php
class Thermos{
private  $thermosProperties=[];
public function __get($thermosProperty){
    if(array_key_exists($thermosProperty,$this->thermosProperties))return "The $thermosProperty of the thermos is: ".  $this->thermosProperties[$thermosProperty];
    else echo "The property '$thermosProperty' was not found.";
}
public function __set($thermosProperty,$value){
    $this->thermosProperties[$thermosProperty]=$value;
}
}
$thermos=new Thermos();
$thermos->price=450;
$thermos->color="beige";
$thermos->origin="Kenya";
echo $thermos->manufacturer;








?>