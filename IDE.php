<?php
trait Preprocessor{
    public function preprocess(){
        echo "Processes done...<br/>";
    }
}

trait Complier{
    public function compile(){
        echo "Complie code...<br/>";
    }
}

trait Assembler{
    public function createObjectCode($assemblerInfo){
        echo "$assemblerInfo<br/>";
    }
}
trait Linker{
    public function createExec(){
        echo "Create the executable file...<br/>";
    }
}

class IDE{
    use Preprocessor,Complier,Assembler,Linker;
    public function run(){
        $this->preprocess();
        $this->compile();
        $this->createObjectCode("Writing code in assembly");
        $this->createExec();
        echo "Execute the file...";
    }
}
$ide=new IDE();
$ide->run();




















?>