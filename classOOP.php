<?php
//I am working with classes,objects,properties and methods
/*class BankAccount{
    //This class has two properties which can be accessed from anywhere outside it
    public $accountNumber;
    public $accountOwner;
    public $bankName="Equity Bank";
    public function showDetails(){
        echo "I am ".$this->accountOwner." my account number is ".$this->accountNumber.".";
        return $this;
    }
    public function showBankName($bankName){
        echo "I save my money with $bankName";
    }
}
$firstAccount=new BankAccount();
$firstAccount->accountOwner="Edgar Lorsch";
$firstAccount->accountNumber=39918194;
$secondAccount=new BankAccount();
$secondAccount->accountNumber=998855;
$secondAccount->accountOwner="Julian Ivan";*/
/*echo $firstAccount->showDetails()." ".$firstAccount->showBankName("Equity Bank")." "."<br>";
echo $secondAccount->showDetails()." ".$secondAccount->showBankName("Diamond Trust Bank")." "."<br>";*/
 /*$firstAccount->showDetails()
                  ->showBankName("Equity Bank");*/




class Customer{
    private $customerName;//I have a private property $customerName which if I try accessing from outside the class,I will receive an error
    //To avoid the error, I have defined two public methods, setCustomerName and getCustomerName() which will assist me access the property
    public function setCustomerName($customerName){//This method will set the value of the private property
        $this->customerName=$customerName;
    }
    public function getCustomerName(){//This method will assist me get the value of the private property
        return $this->customerName;
    }
}
$customer=new Customer();
$customer->setCustomerName("Faith Jeptum");
//echo $customer->getCustomerName();


class Vehicle{
    public $brand;
    public $owner;
    public function showOwner(){
        return "The $this->brand vehicle is owned by $this->owner";
    }
}

$firstVehicle=new Vehicle();
$firstVehicle->owner="Edgar Lorsch";
$firstVehicle->brand="Audi";
//echo $firstVehicle->showOwner();

class Developer{
    public $developerName;
    public $developerRole;
    public $developerCompany;
    public function developerInformation($devName,$devRole,$devCompany){
        $this->developerName=$devName;
        $this->developerRole=$devRole;
        $this->developerCompany=$devCompany;
        return "Hi, I am $this->developerName, I am a $this->developerRole at $this->developerCompany.";
    }
}

$developer=new Developer();
echo $developer->developerInformation("Edgar Lorsch","full stack developer","Turing");
?>