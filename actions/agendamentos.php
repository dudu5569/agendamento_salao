<?php
require_once '../config/conection.php';

class agendamentos{
    public function quant_agend_hoje(){
        global $conn;

        $sql = "SELECT COUNT(*) AS total FROM agendamentos WHERE DATE(data_inicio) = CURDATE()";
        $resultado = $conn->query($sql);

        $dados = $resultado->fetch_assoc();

        return $dados['total'];
    }
}


?>