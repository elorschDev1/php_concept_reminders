<?php
function division($dividend,$divisor){
    //Throw exception if divisor is zero
    if($divisor===0)throw new Exception("Division by zero.");
    else {
        $quotient=$dividend/$divisor;
    
    }
        return $quotient;
}

try{
    division(10,2);
    division(30,-4);
   // division(15,0);
    echo "All  divisions performed successfully.";
}catch(Exception $e){
    echo "Caught exception: ".$e->getMessage();
}




?>