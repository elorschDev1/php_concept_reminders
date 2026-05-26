<?php
//Today I am going to look at the concept of object cloning
//Cloning is creating a copy of an object

//If a property references another object, the property remains a reference
//In other words, when an object has another a property that references another object, that property remains a reference after cloning
class Address{
    public $street;
    public $city;
}

class Person{
    public $name;
    public $address;
    public function __construct($name){
      $this->name=$name;
      $this->address=new Address();//here the address property is a reference
    }
    //Let's look at how to carry out a deep clone using the __clone() magic method
    //This magic method will enable us to create a copy of an object and recursively create a copy of the object refrenced by the properties of the object
    public function __clone(){
      $this->address=clone $this->address;
    }
}
//Let's look at an illustration of how to copy an object via the assignment operator
$bob = new Person("Bob");
//assign bob to alex and change the name property
/*$alex=$bob;
$alex->name="Alex";*/
//show both objects
/*var_dump($alex);
var_dump($bob);*/
//Note, after performing the var_dump on both objects you'll note that the name property in both objects ie 'alex' and 'bob' is the same
//This is because they both reference the same object in memory, and changing the property of one of the objects, causes the change to reflect in both objects


//Copying an object using the clone keyword
//The clone keyword creates a shallow copy of an object, let's take a look at an example to understand this:
$alex=clone $bob;
$alex->name="Alex";
//show both objects
//var_dump($bob);//name property reads "Bob"
//var_dump($alex);//name property reads "Alex" 
//Note, the clone keyword helps us to create another object , "$alex", in memory, therefore, changing the property value of one object doesn't affect the property value of the other object in memory since they do not reference the same object in memory

$bob->address->street="North 1st Street";
$bob->address->city="San Jose";
/*var_dump($bob);
var_dump($alex);*/
//Now note this, the address property of the new Person object still references the same Address object
//This means that both Person objects have the address property that references the same Address object
//Therefore, changing the Address object from $alex will affect $bob
//Let's take a look
$alex->address->street="1 Apple Park Way";
$alex->address->city="Cupertino";
var_dump($bob);
var_dump($alex);



?>