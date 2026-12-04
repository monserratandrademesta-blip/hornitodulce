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

        case "logout":

            $logUsuario = new Usuario("", "");
            $logUsuario->logout();

        break;

        default:
        break;
    }

?>