<?php
require_once 'config/conection.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Salão</title>
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="card shadow-sm border-0 login-container">
    <div class="card-body p-4">

        <h3 class="text-center mb-4">Login</h3>

        <form action="actions/login_auth.php" method="POST">

            <div class="mb-3">
                <label for="text" class="form-label">Usuário</label>
                <input type="text" class="form-control" id="email"
                    name="usuario" placeholder="Digite seu usuario" required>
            </div>

            <div class="mb-4">
                <label for="senha" class="form-label">Senha</label>
                <input type="password" class="form-control" id="senha"
                    name="senha" placeholder="Digite sua senha" required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                Entrar
            </button>

        </form>

    </div>
</div>

    

<script src="assets/js/bootstrap.min.js"></script>
</body>
</html>