<?php
class Player{
    public $playername;
    public $age;
    public function __construct($playername,$age){
        $this->playername=$playername;
        $this->age=$age;    
    }
    public function playerData(){
        return "Hi, I am $this->playername and I am $this->age years old.";
    }
}

$firstPlayer=new Player("Kevin De Bruyne",34);
//echo $firstPlayer->playerData();
function displayInfo($firstPlayer){
    if(!property_exists("Player","playername")&&!property_exists("Player","age"))throw new Exception("The details about the player you are looking for do not seem to exist.");
    else return "Hi am $firstPlayer->playername and I am $firstPlayer->age years old"; 
}
try{
    echo displayInfo($firstPlayer);
}
catch(Exception $e){
    echo "Error Message: ",$e->getMessage();
}








?>