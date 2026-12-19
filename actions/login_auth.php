<?php
require_once '../config/conection.php';
$login = $_POST['usuario'] ?? '';
$senha = $_POST['senha'] ?? '';

class login{
    public function autenticar($login, $senha){
        global $conn;
    
    
        $sql = "SELECT * FROM usuarios where usuario = ?";
        $stmt = $conn->prepare($sql);

        if(!$stmt){
            die("Erro no prepare: " .$conn->error);
        }

        $stmt->bind_param("s", $login);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $usuario_banco = $resultado->fetch_assoc();


        if($usuario_banco && password_verify($senha, $usuario_banco['senha'])){
            if(session_status() === PHP_SESSION_NONE){
                session_start();
            }
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $usuario_banco['id'];
            $_SESSION['usuario_nome'] = $usuario_banco['usuario'];

            header("Location: ../pages/inicio.php");
            exit;
    
            }else{
                header("Location: login_failed.php");
                exit;
        }

    }
}

$log = new login;
$log->autenticar($login, $senha);

?>