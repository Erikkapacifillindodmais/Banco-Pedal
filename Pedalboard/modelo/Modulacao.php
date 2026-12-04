<?php

require_once("modelo/Pedal.php");

class Modulacao extends Pedal{

    #[Override]
    public function getTipo()
    {
       return 'M';
    }

}