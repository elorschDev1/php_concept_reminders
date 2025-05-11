<?php
include "Female.php";
class Lady extends Female{
    public $residence;
    public $spouse;
    public function ladyInformation(){
        return "$this->name is a $this->gender, she is married to $this->spouse, they live in $this->residence.";
    }
}

$lady=new Lady();
$lady->name="Olivier Sarah";
$lady->gender="female";
$lady->residence="Donholm";
$lady->spouse="Edgar Lorsch";
echo $lady->ladyInformation();



?>