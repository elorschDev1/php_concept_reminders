<?php
class Building{
   public $tenantCount;
   public $landlord;
   function __construct($tenantCount,$landlord){
    $this->tenantCount=$tenantCount;
    $this->landlord=$landlord;
   }
   public function __set($name,$value){
    $name=$value;
   }
}

$newBuilding=new Building(45,"Mwas Kimeu");
$newBuilding->location="Donholm";
//echo $newBuilding->location;




?>