<?php
//A magic method is a method that is called in certain situations, like when trying to access a property that doesn't exist or when an object is used as a string
//Let's take a look at how the __get() and __set() methods can be used
//__get(), invoked when trying to read the value of a non existent or inaccessible property
//__set(), invoked when writing a value to a non existent or inaccessible property

class Student{
    private $data=[];
    //Called when reading a property that doesn't exist or is private
    public function __get($name){
        if(array_key_exists($name,$this->data))return $this->data[$name];
        else return "The property '$name' has not been found.";
    }
    //Called when writing to a property that doesn't exist or is private
    public function __set($name,$value){
        $this->data[$name]=$value;
    }
}

$student=new Student();
$student->name="Edgar Lorsch";// calls __set("name","Edgar") since the name property doesn't exist in the Student Class
$student->age=23;//calls __set("age",23) since the age property doesn't exist in the Student Class
$student->role="Full stack developer";
echo $student->name . "<br>";
echo $student->age . "<br>";
echo $student->email. "<br>";//The message, the property 'email' has not been found since the __set() method wasn't called for this particular property
echo $student->role;



?>