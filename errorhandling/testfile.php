<?php
try{
    $username=$_POST["username"];
    if(filter_has_var(INPUT_POST,"username"))echo "Hi there $username, welcome to today's session";
   // else throw new Exception("The username does not exist in the post request.");
   else echo "The username does not exist in the post request.";
}catch(Exception $e){
    echo $e->getMessage();
}










?>