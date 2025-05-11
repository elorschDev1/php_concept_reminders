<?php
/*class BankDetails{
    private $accountNumber;
    private $balance;
    //I have used the construct() function to initialize the accountNumber and balance properties
    public function __construct($accountNumber,$balance){
        $this->accountNumber=$accountNumber;
        $this->balance=$balance;
    }
  public  function retrieveDetails(){
  return "Account number $this->accountNumber has a balance of $this->balance.";
   }
        
    }
//Creating an instance of the class automatically calls the constructor method
    $account=new BankDetails(1,100);
echo $account->retrieveDetails();*/

class BankDetails{
    //This constructor has parameters that include access modifiers
    //Hence they'll be treated as both the constructor's arguments and the object's properties
   public $owner;
    function __construct(private $accountNumber,private $balance, $owner){
        $this->owner=$owner;
        
    }

    public function retrieveDetails(){
        return "Account number $this->accountNumber has a balance of $this->balance,its owned by $this->owner.";
    }
}

$account=new BankDetails(12,18000,"Edgar");
echo $account->retrieveDetails();
?>