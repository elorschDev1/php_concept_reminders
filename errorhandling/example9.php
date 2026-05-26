<?php
class EmptyEmailException extends Exception{};
class InvalidEmailException extends Exception{};
$email="someuser@example..com";
try{
    //Throw exception if the email is empty
    if($email==="")throw new EmptyEmailException("Please enter your email address.");
    //Throw exception if the email is not valid
    if(filter_var($email,FILTER_VALIDATE_EMAIL)===false)throw new InvalidEmailException("$email is not a valid email exception.");
    echo "SUCCESS: Email validation successful.";
}catch(EmptyEmailException $e){
    echo $e->getMessage();
}catch(InvalidEmailException $e){
    echo $e->getMessage();
}



?>