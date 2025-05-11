<?php
class Dispenser{
    public $model;
    public $origin;
    public function machineDetails(){
        return "The $this->model dispenser is of $this->origin origin.";
    }
}




?>