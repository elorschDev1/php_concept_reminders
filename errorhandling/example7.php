<?php
class DataNotMatchingException extends ErrorException{
    public function showDataTypeError(){
        return "Error Associated With the Data : ". $this->getMessage();
    }
}
$certainData=9;
function checkDataType($receivedData){
    if(gettype($receivedData)!=="string")throw new DataNotMatchingException("The value $receivedData is not of the correct data type.");
    else return $receivedData;
}
try{
    echo checkDataType($certainData);  
}catch(DataNotMatchingException $e){
    echo $e->showDataTypeError();
}










?>