<?php

require_once("modelo/Pedal.php");

class Ganho extends Pedal{

    #[Override]
    public function getTipo()
    {
       return 'G';
    }

}