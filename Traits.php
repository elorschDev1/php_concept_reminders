<?php
//Today I will learn how to use traits, which enable code reusability in classes that are not in the same class hierachy
trait Logger{
    public function log($msg){
        echo "<pre>";
        echo date("Y-m-d h:i:s").":".'(" .__CLASS__ .")' .$msg . "<br/>";
        echo "</pre>";

    }
}

class UserBankAccount{
    use Logger;
    private $accountNumber;
    public function __construct($accountNumber){
        $this->$accountNumber=$accountNumber;
        $this->log("A new bank account with the number $accountNumber has been created.");
    }
}

$firstAccount=new UserBankAccount(22334);

class User{
    use Logger;
    public function __construct(){
        $this->log("A new user has created an account.");
    }
}
$user=new User();



?>