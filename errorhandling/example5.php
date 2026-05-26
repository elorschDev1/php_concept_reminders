<?php
//Creating a custom exception class
//To create a custom exception handler, you must create a special class with functions that can be called when an exception occurs in PHP.
//The class must be an extension of the exception class.
//The custom exception class inherits the properties from PHP's exception class and you can add custom functions to it.

class CustomException extends Exception{
    public function errorMessage(){
        $errorMsg="Error on line " .$this->getLine() . "in " .$this->getFile(). " .". "<b>" .$this->getMessage() . "</b> is not a valid email address";
        return $errorMsg;
    }
}
$email="someone@example.com";
try{
    if(filter_var($email,FILTER_VALIDATE_EMAIL)===FALSE){
        throw new CustomException($email);
    }
}
catch(customException $e){
    echo $e->errorMessage();
}




















?>