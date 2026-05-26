<?php
include "Dumper.php";

class ConsoleDumper extends Dumper
{
	public function dump($data)
	{
		var_dump($data);
	}
}

$consoleDumper=new ConsoleDumper();
$consoleDumper->dump("Print to the console.");