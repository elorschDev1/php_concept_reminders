<?php
require "Animal.php";
class Cheetah extends Animal{
    public $animalname;
    public $animaltype;
    function __construct($animalname,$animaltype){
        $this->animalname=$animalname;
        $this->animaltype=$animaltype;       
    }
    public function animalinformation(){
      return "This is the latest animal specie, its name is $this->animalname,its of type $this->animaltype.<br>";   
    }
}

$cheetah=new Cheetah("cheetah","wild animal");
echo $cheetah->animalinformation();
$animal=new Animal("dog","domestic animal");
echo $animal->animalinformation();








?>