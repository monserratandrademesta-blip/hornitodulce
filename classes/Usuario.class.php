<?php

class Usuario{

    //atributos o propiedades del objeto
    private $usu;
    private $pass;

    //constructor
    function __construct($nom, $pwd){
        $this->usu = $nom;
        $this->pass = $pwd;
    }

    //metodos
    function login(){

        session_start();

        // Administradora
        if($this->usu == "mechita" && $this->pass == "54321"){

            $_SESSION['usu'] = $this->usu;
            $_SESSION['tipo'] = "admin";

            header("Location: ../admin.php");
            die();
        }

        // Empleada
        if($this->usu == "mely" && $this->pass == "12345"){

            $_SESSION['usu'] = $this->usu;
            $_SESSION['tipo'] = "empleado";

            header("Location: ../caja.php");
            die();
        }

        // Cliente
        if($this->usu == "atiziri" && $this->pass == "543210"){

            $_SESSION['usu'] = $this->usu;
            $_SESSION['tipo'] = "cliente";

            header("Location: ../index.php");
            die();
        }

        // Usuarios registrados
        if(isset($_SESSION['usu_registrado'])){

            if($this->usu == $_SESSION['usu_registrado'] && $this->pass == $_SESSION['pass_registrado']){

                $_SESSION['usu'] = $this->usu;
                $_SESSION['tipo'] = "cliente";

                header("Location: ../index.php");
                die();
            }
        }

        echo("Acceso Denegado...");
        http_response_code(401);

        header("refresh:5; url=../rechazo.php");
        die();
    }

    function registrar($nombre){

        session_start();

        $_SESSION['nombre_registrado'] = $nombre;
        $_SESSION['usu_registrado'] = $this->usu;
        $_SESSION['pass_registrado'] = $this->pass;

        header("Location: ../login.php");
        die();
    }

    function logout(){

        session_start();
        session_destroy();
        header("refresh:0; url=../index.php");
        die();
    }

}

?>