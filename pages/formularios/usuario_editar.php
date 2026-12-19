
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
$paginaAtual = 'usuarios';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuário</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
<div class="layout">
    <?php require_once '../includes/menu_formularios.php'; ?>

    <main class="main-content">
        <div class="topbar">
            <div>
                <h2>Editar usuário</h2>
                <p class="welcome">Atualize os dados do administrador.</p>
            </div>
        </div>

        <div class="content-card form-card">
            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Nome</label>
                    <input type="text" name="nome" class="form-control" value="" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nome de usuário</label>
                    <input type="text" name="usuario" class="form-control" value="" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Nova senha</label>
                    <input type="password" name="senha" class="form-control"
                        placeholder="Deixe em branco para manter a senha atual">
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-pink">Salvar alterações</button>
                    <a href="usuarios.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </main>
</div>
</body>
</html>
