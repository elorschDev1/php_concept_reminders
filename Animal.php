<?php
class Animal{
    public $name;
    public $type;
    public function __construct($animalname,$animaltype){
        $this->name=$animalname;
        $this->type=$animaltype;
    }
    public function  animalinformation(){
        return "The animal is $this->name, its a $this->type animal.";
    }


}
?>