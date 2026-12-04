<?php

require_once("modelo/Pedal.php");

class Ambiencia extends Pedal{

    #[Override]
    public function getTipo()
    {
       return 'A';
    }

}