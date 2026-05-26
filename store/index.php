<?php
//Let's see how to use a class that belongs to a namespace in this file

use Store\Model\Customer;

require 'src/Model/Customer.php';
$customer=new Customer("Bob");
echo $customer->getName();





?>