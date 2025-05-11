<?php
include "BankAccount.php";
class SavingAccount extends BankAccount{
    private $interestRate;
    public function setInterestRate($interestRate){
        $interest=$this->interestRate;
    }
    public function addInterest(){
        $interest=$this->interestRate*$this->getBalance();
        $this->deposit($interest);
    }
}

$account= new  SavingAccount();
$account->deposit(100);
$account->setInterestRate(0.05);
$account->addInterest();
echo $account->getBalance();



?>