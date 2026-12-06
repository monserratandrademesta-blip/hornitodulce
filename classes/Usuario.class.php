<?php

    class Usuario{

        //Atributos
        private $usu;
        private $pass;

        //Constructor
        function __construct($nom, $pwd){
            $this->usu = $nom;
            $this->pass = $pwd;
        }

        //Métodos
        function login(){

            $usulocal = "mely";
            $passlocal = "12345";

            if($this->usu == $usulocal){
                if($this->pass == $passlocal){

                session_start();
                $_SESSION['usu'] = $this->usu;

                header("Location: ../aceptacion.php");
                die();
                }
            }

            echo("Acceso Denegado...");
            http_response_code(401);

            header("refresh:5; url=../rechazo.php");
            die();
        }

        function logout(){
            session_start();
            session_destroy();
            header("refresh:0; url=../login.php");
            die();
        }

        function registro(){

        }
    }

?>