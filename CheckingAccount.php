<?php
require "BankAccount.php";
class CheckingAccount extends BankAccount{
    private $minBalance;
    public function __construct($amount,$minBalance){
        if($amount>0&&$amount>=$minBalance){
            parent::__construct($amount);//Here, the CheckingAccount class is initializing the amount property of its parent class, to the argument that will be passed to the amount parameter
            $this->minBalance=$minBalance;
        }     
    else{
        throw new InvalidArgumentException("amount must be more than zero and higher than the minimum balance.");
    }
}
public function withdraw($amount){
    $canWithdraw=$amount>0&&$this->getBalance()-$amount>$this->minBalance;
    if($canWithdraw){
        parent::withdraw($amount);//Here, the CheckingAccount class is calling the withdraw() method of the BankAccount class which is its parent
        return true;
    }
    return false;
}
}


$checkingAccount=new CheckingAccount(28000,14000);
echo $checkingAccount->withdraw(2500);
?>