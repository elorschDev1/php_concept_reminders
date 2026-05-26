<?php
//Step1: Define a custom exception class
class PlayerNotFoundException extends Exception{
    public function errorMessage(){
        return "Custom Error :". $this->getMessage();
    }
}

//Function that might throw our exception
function findPlayer($playername){
    $players=["Ronaldo","Hazard","De Bruyne"];
    if(!in_array($playername,$players))throw new PlayerNotFoundException("Player $playername does not exist.");
    return "$playername found.";
}
try{
    echo findPlayer("Kevin De Bruyne");
}catch(PlayerNotFoundException $e){
    echo $e->errorMessage();
}
catch(Exception $e){
    echo "General error: ".$e->getMessage();
}
















?>