
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
$paginaAtual = 'agendamentos';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo agendamento</title>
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
                <h2>Novo agendamento</h2>
                <p class="welcome">Registre um novo horário.</p>
            </div>
        </div>

        <div class="content-card form-card">
            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Nome do cliente</label>
                    <input type="text" name="cliente" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Serviços</label>
                    <select name="servicos[]" class="form-select" multiple required>
                        <option value="">Selecione os serviços</option>
                        <option value="1">Serviço ilustrativo</option>
                    </select>
                    <small class="text-muted">Você poderá selecionar mais de um serviço.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Data e hora de início</label>
                    <input type="datetime-local" name="data_inicio"
                        class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Data e hora de término</label>
                    <input type="datetime-local" name="data_fim"
                        class="form-control" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="agendado">Agendado</option>
                        <option value="cancelado">Cancelado</option>
                        <option value="em_andamento">Em andamento</option>
                        <option value="concluido">Concluído</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-pink">Cadastrar</button>
                    <a href="agendamentos.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </main>
</div>
</body>
</html>
