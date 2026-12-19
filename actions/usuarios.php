<?php
require_once '../config/conection.php';
    class usuarios{
        public function quant_usuarios(){
            global $conn;
            $sql = "SELECT count(*) AS total from usuarios";
            $resultado = $conn->query($sql);

            $dados = $resultado->fetch_assoc();

            return $dados['total'];

        }
    }

?>