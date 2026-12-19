<?php
    class conexao{
        public function conectar(){
            $host = "localhost";
            $database = "salao_db";
            $user = "root";
            $pass = "123";
            $port = "3306";
            $charset = "utf8mb4";

            try{
                $conn = new mysqli($host, $user, $pass, $database, $port);
                mysqli_set_charset($conn, $charset);

                return $conn;
            } catch(Throwable $th){
                die("Não foi possível realizar a conexão!");
            }
            
        }
    }

    $conexao = new conexao;
    $conn = $conexao->conectar();

?>