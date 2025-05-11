<?php
//Readonly properties: these are properties that can only be initialised once within a class
//Readonly properties are only used with properties that have a type
class User{
    public readonly string $username;
    public function __construct($username) {
       $this->username=$username; 
    }
    public function showUsername(){
        return "Hello everyone, I am $this->username";
    }
}

$firstUser=new User("Olivier Sarah");
print ($firstUser->showUsername());


?>
