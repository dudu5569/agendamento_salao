
<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit;
}

$paginaAtual = 'usuarios';
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="layout">

    <?php require_once 'includes/menu.php'; ?>

    <main class="main-content">

        <div class="topbar">
            <div>
                <h2>Usuários</h2>
                <p class="welcome">Gerenciamento de administradores do sistema.</p>
            </div>

            <span class="text-muted">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($nomeUsuario) ?>
            </span>
        </div>

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold">Usuários cadastrados</h5>

                <a href="formularios/usuario_novo.php" class="btn btn-pink">
                    <i class="bi bi-plus-lg"></i> Adicionar usuário
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuário</th>
                            <th>Nome</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>admin</td>
                            <td>Administrador</td>
                            <td>
                                <a href="formularios/usuario_editar.php?id=1" class="btn-action btn-edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn-action btn-delete"
                                    onclick="confirmarRemocao()">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>

                </table>
            </div>

        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/admin.js"></script>
</body>
</html>
