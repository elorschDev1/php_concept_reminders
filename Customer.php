<?php
class Customer{
    private string $name;
    public function setName(string $name){
        $this->name=$name;
    }
    public function getName(){
        return $this->name;
    }
}
$customer=new Customer();
$customer->setName("Edgar Lorsch");
echo $customer->getName();