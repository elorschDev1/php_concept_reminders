<?php

require_once "PlayerInterface.php";
use Football\Contracts\PlayerInterface;

class DefensiveMid implements PlayerInterface{
    public string $playerName;
    public string $playerPosition;
    public string $countryOfOrigin;
    public function __construct(string $playerName,string $playerPosition, string $countryOfOrigin){
        $this->playerName=$playerName;
        $this->playerPosition=$playerPosition;
        $this->countryOfOrigin=$countryOfOrigin;
    }

    #[Override]
    public function showPlayerPosition(){
    return "$this->playerName is a $this->playerPosition.".PHP_EOL;
    }

    #[Override]
    public function showPlayerOrigin(){
        return "$this->playerName comes from $this->countryOfOrigin.".PHP_EOL;
    }

}


$firstDefensiveMidfielder=new DefensiveMid("Moises Caicedo","defensive midfielder","Ecuador");
$secondDefensiveMidfielder=new DefensiveMid("Declan Rice","defensive midfielder","England");

echo $firstDefensiveMidfielder->showPlayerOrigin();
echo $firstDefensiveMidfielder->showPlayerPosition();

echo $secondDefensiveMidfielder->showPlayerOrigin();
echo $secondDefensiveMidfielder->showPlayerPosition();

?>