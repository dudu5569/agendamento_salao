<?php
require_once '../config/conection.php';

class pagamentos{
    public function quant_pag_hoje() {
        global $conn;

        $sql = "SELECT COALESCE(SUM(p.valor_agendamento), 0) as total 
            from pagamentos as p inner join agendamentos as a
            on p.id_agendamento = a.id 
            where p.status_pagamento = 'concluido' AND 
            DATE(a.data_inicio) = CURDATE(); ";
        
        $resultado = $conn->query($sql);

        $dados = $resultado->fetch_assoc();

        return $dados['total'];
    }
}


?>