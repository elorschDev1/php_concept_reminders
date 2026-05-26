<?php
//Create a function with an exception
function checkNum($number){
    if($number>1)throw new Exception("Value must be 1 or below.");
    return "Great, you passed in the digit $number as an argument";
}
//checkNum(2);


//Now, let's use a try catch block to check the outcome
try{
   echo  checkNum(-9);
    
   // echo "If you see this, the number is 1 or below.";
}
catch(Exception $e){
    echo $e->getMessage();
}
//How it works:
//1)The checkNum() function is created. It checks if the number is greater than 1. If it is, an exception is thrown.
//2)The checkNum() function is called in a try block
//3)The exception within the checkNum() function is thrown
//4)The catch block retrieves the exception and creates an object ($e)containing the exception information
//5)The error message from the exception is echoed by calling $e->getMessage() from the exception object







?>