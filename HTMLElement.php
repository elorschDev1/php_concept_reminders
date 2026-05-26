<?php
class HTMLElement{
    private $attributes=[];
    private $tag;
    public function __construct($tag){
    $this->tag=$tag;
    }
    //The set() method is a magic method that is invoked when writing a value to a non-existing or inaccessible property
    public function __set($name,$value){
    $this->attributes[$name]=$value;
    }
    public function __get($name){
  if(array_key_exists($name,$this->attributes)){
    return $this->attributes[$name];
      }
    }
    public function html($innerHTML=""){
        $html="<{$this->tag}";
        foreach($this->attributes as $key=>$value){
         $html.='' .$key. '=' .$value;
        }
        $html.='>';
        $html.=$innerHTML;
        $html.="</$this->tag>";
        return $html;
    }
}
$div=new HTMLElement("div");
$div->id="page";
$div->class="light";
echo $div->html("Hello Olivier Sarah");
?>