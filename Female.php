<?php
class Female{
    public string  $name;
    public string $gender;
    public int $age;
    public function __construct(string $name,string $gender,int $age){
     $this->name=$name;
     $this->gender=$gender;
     $this->age=$age;
    }
    //I will now use the __toString() method to enable me to use the Female object as a string
    public function __toString(){
        return "$this->name is $this->age years old.";
    }
    //I will now use the __call() method to identify any methods that are non existent and were called with any sort of arguments
    public function __call($certainMethod,$passedArguments){
        echo "The method '$certainMethod' does not exist in the object's instance.";
        echo "<br>";
        print_r($passedArguments);
    }
}

$female=new Female("Olivier Sarah","female",36);
echo $female;
echo $female->residence("Donholm");
echo $female->spouse("Edgar Lorsch");
echo $female->daughters("Bianca","Amie","Sophie");







?>