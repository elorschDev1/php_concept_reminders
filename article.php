<?php
require "HTMLElement.php";
$article=new HTMLElement("article");
$article->id="main";
$article->class="light";
//Show the attributes
echo $article->class. '<br>';
echo $article->id . '<br>';





?>