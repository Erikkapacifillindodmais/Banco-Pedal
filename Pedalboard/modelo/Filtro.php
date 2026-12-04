<?php

require_once("modelo/Pedal.php");

class Filtro extends Pedal{

    #[Override]
    public function getTipo()
    {
       return 'F';
    }

}