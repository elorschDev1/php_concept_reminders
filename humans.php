<?php
class Humans{
    public $name;
    public $age;
    public string $residence;// this is a typed property, it cannot be accessed before initialisation
    //If you try accessing before initialisation it results into a fatal error
    public $spouse;
    function __construct($name,$age,$residence){
        $this->name=$name;
        $this->age=$age;   
        $this->residence=$residence; //here, I have initialised the private typed property, that is why I am able to access it outside the class
    }
    function personInformation(){
        return "Hi, my name is $this->name and I am $this->age years of age.";
    }
}

$firstHuman=new Humans("Edgar Lorsch",23,"Donholm");
echo $firstHuman->personInformation();
print($firstHuman->residence);
$secondHuman=new Humans("Edgar Lorsch",23,"Donholm");
$secondHuman->spouse="Olivier Sarah";
print($secondHuman->spouse);
?>