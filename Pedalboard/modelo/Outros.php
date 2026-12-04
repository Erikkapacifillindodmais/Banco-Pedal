<?php

require_once("modelo/Pedal.php");

class Outros extends Pedal{

    #[Override]
    public function getTipo()
    {
       return 'O';
    }


}