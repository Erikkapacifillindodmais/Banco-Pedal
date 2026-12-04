<?php

require_once("DAO/PedalDAO.php");

do{

    echo "\n==============================\n";
    echo "   GERENCIADOR DE PEDAIS\n";
    echo "==============================\n";
    echo "1 - Adicionar pedal\n";
    echo "2 - Listar pedais\n";
    echo "3 - Buscar pedal\n";
    echo "4 - Apagar pedal\n";
    echo "0 - Sair\n";
    echo "==============================\n";

    $resposta = readline("Escolha: ");

    switch($resposta){

        case 1:

            echo "\n==============================\n";
            echo "       TIPOS DE PEDAIS\n";
            echo "==============================\n";
            echo "1 - Ambiencia\n";
            echo "2 - Filtro\n";
            echo "3 - Ganho\n";
            echo "4 - Modulação\n";
            echo "5 - Outros\n";
            echo "0 - Cancelar\n";
            echo "==============================\n";

            $input = readline("Qual tipo?");

            $nome =readline("Qual o nome do Pedal");

            $marca = readline("Qual a marca do pedal");

            $anoProducao = readline("Ano de produção: ");

            $voltagem = readline("Voltagem: ");

            $corrente = readline("Corrente: ");

            $centroPositivo = readline("Centro positivo (sim/não): ");

            $stereo = readline("Stereo (sim/não): ");

            $truebypass = readline("True Bypass (sim/não): ");

            switch( $input ){

                case 1:

                    new Ambiencia($nome,$marca,$subtipo,$anoProducao,$voltagem,$corrente,$centroPositivo,$stereo,$truebypass);

                    break;

                case 2:

                    new Filtro($nome,$marca,$subtipo,$anoProducao,$voltagem,$corrente,$centroPositivo,$stereo,$truebypass);

                    break;

                case 3:

                    new Ganho($nome,$marca,$subtipo,$anoProducao,$voltagem,$corrente,$centroPositivo,$stereo,$truebypass);

                    break;

                case 4:

                    new Modulacao($nome,$marca,$subtipo,$anoProducao,$voltagem,$corrente,$centroPositivo,$stereo,$truebypass);

                    break;

                case 5:

                    new Outros($nome,$marca,$subtipo,$anoProducao,$voltagem,$corrente,$centroPositivo,$stereo,$truebypass);

                    break;

                case 0:

                    break;

                default:

                    break;

            }

            break;

        case 2:

            break;

        case 3:

            break;

        case 4:

            break;

        case 0:

            break;

        default:

            break;

    }


}while($resposta == 0);