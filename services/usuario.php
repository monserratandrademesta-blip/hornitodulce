<?php

    if(!isset($_REQUEST['req'])){
        header("refresh:0; url=../login.php");
        die();
    }

    require_once("../classes/Usuario.class.php");

    switch($_REQUEST['req']){

        case "Login":

            $usu = $_REQUEST["usu"];
            $pass = $_REQUEST["pass"];

            $logUsuario = new Usuario($usu, $pass);
            $logUsuario->login();

        break;

<<<<<<< HEAD
=======
        case "Registro":

            $nombre = $_REQUEST["nombre"];
            $usu = $_REQUEST["usu"];
            $pass = $_REQUEST["pass"];

            $nuevoUsuario = new Usuario($usu, $pass);
            $nuevoUsuario->registrar($nombre);

        break;

        case "logout":

            $logUsuario = new Usuario("", "");
            $logUsuario->logout();

        break;

>>>>>>> 27bf48f2deb56336e7debc198f31ff6206713b51
        default:
        break;
    }

?>