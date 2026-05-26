<?php
$customers=[
    ["id"=>1,"name"=>"John","credit"=>20000],
    ["id"=>3,"name"=>"Alice","credit"=>10000],
    ["id"=>2,"name"=>"Bob","credit"=>15000]
];

class Comparator{
    private $key;
    public function __construct(string $key){
        $this->key=$key;
    }
    public function __invoke($a,$b){
        return $a[$this->key]<=>$b[$this->key];
    }
}

usort($customers,new Comparator("credit"));
print_r($customers);

$numbers=[2,1,3];
usort($numbers,fn ($x,$y)=> $y <=> $x);
print_r($numbers);






?>