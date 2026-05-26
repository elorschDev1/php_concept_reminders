<?php
//An interface lets you define which public methods a class must implement, without defining how they should be implemented
//Interfaces are declared using the interface keyword, and the methods in them must be public

namespace Football\Contracts;

interface PlayerInterface{
    public function showPlayerPosition();
    public function showPlayerOrigin();
}


?>