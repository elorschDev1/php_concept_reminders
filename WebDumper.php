<?php
include "Dumper.php";
class WebDumper extends Dumper{
    public function dump($data){
        echo '<pre>';
        var_dump($data);
        echo'</pre>';
    }
}
$webDumper=new WebDumper();
$webDumper->dump("PHP abstract class is awesome");


?>