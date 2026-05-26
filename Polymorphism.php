<?php
//Polymorphism: objects of different classes respond differently to the same message
//Let us implement polymorphism using an abstract class
//What is an abstract class? Its a class that can not be instantiated, it defines an interface for other classes to extend
//An abstract method is a method that does not have an implementation

abstract class Person{
    abstract public function greet();
}

class English extends Person{
    public function greet(){
        return "Hello, I am an English person.";
    }
}

class French extends Person{
    public function greet(){
        return "Bonjour, Je suis homme Francais";
    }
}

class African extends Person{
    public function greet(){
        return "Hello, I am from the land of Africa.";
    }
}

//Now, I'll create a function that will accept an array of Person objects and call the greet() method of each object
function greeting($people){
foreach($people as $person){
    echo $person->greet() .'<br>';
}
}

//I'll then define an array of objects of the African, English and German classes and pass it to the greeting function

$people=[
    new English(),
    new African(),
    new French()
];

//greeting($people);

//Let's now learn how to implement polymorphism using interfaces
//An interface allows you to specify a construct that a class must implement
//It consists of methods that contain no implementation
//All its methods must be public
//A class that implements an interface is a concrete class
// a concrete class needs to implement all methods of the interface


interface ProgrammingLanguage{
    public function showLanguage();
}

class JavaScript implements ProgrammingLanguage{
    public function showLanguage(){
        return "I am Javascript, I run on both the browser and the server.";
    }
}

class PHP implements ProgrammingLanguage{
    public function showLanguage(){
        return "I am PHP, I am efficient at server side operations.";
    }
}

class Python implements ProgrammingLanguage{
    public function showLanguage(){
     return "I am Python, I am efficient in server side and AI and ML operations.";   
    }
}

//I'll now define a function that accepts an array of objects that implements the ProgrammmingLanguage Interface
function showLanguage($languages){
    foreach($languages as $language){
        echo $language->showLanguage(). '<br>';
    }
}

//I'll  now define an array of ProgrammingLanguage objects and pass it to the showLanguages() function
$langauages=[
    new JavaScript(),
    new PHP(),
    new Python()
];

showLanguage($langauages);
?>