<?php
//An abstarct class is a class which can not be instantiated
//It defines an interface for other classes to extend
abstract class Dumper{
    abstract public function dump($data);
}
?>