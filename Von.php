<?php
include "Dispenser.php";
class Von extends Dispenser{
    public $price;
    public function priceRange(){
        return "The $this->model costs $this->price.";
    }
}

$von_dispenser=new Von();
$von_dispenser->model="Von";
$von_dispenser->origin="French";
$von_dispenser->price=35000;
print $von_dispenser->machineDetails();
print $von_dispenser->priceRange();

?>