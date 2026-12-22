
<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit;
}

$paginaAtual = 'agendamentos';
$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Administrador';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos</title>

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
                <h2>Agendamentos</h2>
                <p class="welcome">Gerenciamento dos horários agendados.</p>
            </div>

            <span class="text-muted">
                <i class="bi bi-person-circle"></i>
                <?= htmlspecialchars($nomeUsuario) ?>
            </span>
        </div>

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold">Agendamentos cadastrados</h5>

                <a href="formularios/agendamento_novo.php" class="btn btn-pink">
                    <i class="bi bi-plus-lg"></i> Novo agendamento
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Serviço</th>
                            <th>Início</th>
                            <th>Fim</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>João</td>
                            <td>Corte de cabelo</td>
                            <td>18/12/2026 14:00</td>
                            <td>18/12/2026 14:30</td>
                            <td><span class="badge bg-success">Agendado</span></td>
                            <td>
                                <a href="formularios/agendamento_editar.php?id=1" class="btn-action btn-edit">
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
