<?php
class Vehicle{
    public $brand;//property
    public $number_plate;//property
    public $owner;//property
    public function vehicleInformation(){//method
        return "The vehicle brand is  $this->brand its owned by $this->owner, the car's number plate is $this->number_plate.";
    }
    private $price;
    public function setCarPrice($certainPrice){
        $this->price=$certainPrice;
    }
    public function getCarPrice(){
        return $this->price;
    }

}
$first_vehicle=new Vehicle();
$first_vehicle->brand="Audi";
$first_vehicle->number_plate="KBK 351B";
$first_vehicle->owner="Edgar Lorsch";
echo $first_vehicle->vehicleInformation();
$first_vehicle->setCarPrice(1250000);
echo $first_vehicle->getCarPrice();


?>