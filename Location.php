<?php
class Location{
    public $name;
    public $population;
    public $constituency;
    public function __construct($name,$population,$constituency){
        $this->name=$name;
        $this->population=$population;
        $this->constituency=$constituency;
    }
    
}

$fedha=new Location("Fedha",50000,"Embakasi Central");
$donholm=clone $fedha;// I am creating a shallow copy of the $fedha object
//The clone keyword creates a copy of the Location object
//This means that there are currently two objects in memory, therefore, changing the property of one object doesn't affect the property values of the other object
$donholm->name="Donholm";
$donholm->population=120000;
$donholm->constituency="Embakasi East";
$buruburu=clone $fedha;
$buruburu->name="BuruBuru";
$buruburu->population=150000;
$buruburu->constituency="Makadara";
var_dump($fedha);
var_dump($donholm);
var_dump($buruburu);






?>