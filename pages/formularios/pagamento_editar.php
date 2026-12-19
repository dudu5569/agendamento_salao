
<?php
session_start();
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
$paginaAtual = 'pagamentos';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar pagamento</title>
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
                <h2>Editar pagamento</h2>
                <p class="welcome">Atualize os dados do pagamento.</p>
            </div>
        </div>

        <div class="content-card form-card">
            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Agendamento</label>
                    <select name="agendamento_id" class="form-select" required>
                        <option value="">Selecione um agendamento</option>
                        <option value="1">Agendamento ilustrativo #1</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Valor (R$)</label>
                    <input type="number" name="valor" class="form-control"
                        min="0" step="0.01" value="" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Forma de pagamento</label>
                    <select name="forma_pagamento" class="form-select" required>
                        <option value="">Selecione</option>
                        <option value="dinheiro">Dinheiro</option>
                        <option value="pix">Pix</option>
                        <option value="cartao_credito">Cartão de crédito</option>
                        <option value="cartao_debito">Cartão de débito</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Data do pagamento</label>
                    <input type="datetime-local" name="data_pagamento"
                        class="form-control" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-pink">Salvar alterações</button>
                    <a href="pagamentos.php" class="btn btn-secondary">Cancelar</a>
                </div>

            </form>
        </div>
    </main>
</div>
</body>
</html>
