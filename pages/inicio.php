
<?php
require_once '../config/conection.php';
require_once '../actions/usuarios.php';
require_once '../actions/agendamentos.php';
require_once '../actions/pagamentos.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit;
}

$nomeUsuario = $_SESSION['usuario_nome'] ?? 'Administrador';

$qntduser = new usuarios;
$totalUser =  $qntduser->quant_usuarios();

$qntdagen = new agendamentos;
$totalAgend = $qntdagen->quant_agend_hoje();

$agendPend = $qntdagen->agend_pend_hoje();

$pagamentos_hoje = new pagamentos;
$total_pag_hoje = $pagamentos_hoje->quant_pag_hoje();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <h4><i class="bi bi-calendar-check"></i> Meu Sistema</h4>

        <p class="menu-title">Principal</p>

        <a href="inicio.php" class="active">
            <i class="bi bi-house-door"></i> Dashboard
        </a>

        <a href="agendamentos.php">
            <i class="bi bi-calendar-event"></i> Agendamentos
        </a>

        <a href="pagamentos.php">
            <i class="bi bi-cash-coin"></i> Pagamentos
        </a>

        <p class="menu-title">Administração</p>

        <a href="usuarios.php">
            <i class="bi bi-people"></i> Usuários
        </a>

        <a href="usuario_novo.php">
            <i class="bi bi-person-plus"></i> Adicionar usuário
        </a>

        <a href="servicos.php">
            <i class="bi bi-list-check"></i> Serviços
        </a>

        <a href="servico_novo.php">
            <i class="bi bi-plus-circle"></i> Adicionar serviço
        </a>

        <p class="menu-title">Conta</p>

        <a href="sair.php">
            <i class="bi bi-box-arrow-left"></i> Sair
        </a>

    </aside>


    <main class="main-content">

        <div class="topbar">
            <div>
                <h2>Dashboard</h2>

                <p class="welcome mb-0">
                    Bem-vindo(a), <?= htmlspecialchars($nomeUsuario) ?>!
                </p>
            </div>

            <span class="text-muted">
                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($nomeUsuario) ?>
            </span>
        </div>


        <!-- INDICADORES -->
        <div class="row g-3">

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between">
                        <h6>Agendamentos hoje</h6>
                        <i class="bi bi-calendar-event card-icon"></i>
                    </div>

                    <h3><?= htmlspecialchars($totalAgend) ?></h3>
                    <small class="text-muted">Agendamentos do dia</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between">
                        <h6>Pagamentos recebidos</h6>
                        <i class="bi bi-currency-dollar card-icon"></i>
                    </div>

                    <h3>R$ <?= htmlspecialchars($total_pag_hoje) ?></h3>
                    <small class="text-muted">Total recebido hoje</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between">
                        <h6>Agendamentos pendentes</h6>
                        <i class="bi bi-list-check card-icon"></i>
                    </div>

                    <h3><?= htmlspecialchars($agendPend) ?></h3>
                    <small class="text-muted">Agendamentos Pendentes Hoje</small>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="dashboard-card">
                    <div class="d-flex justify-content-between">
                        <h6>Usuários cadastrados</h6>
                        <i class="bi bi-people card-icon"></i>
                    </div>

                    <h3><?= htmlspecialchars($totalUser) ?></h3>
                    <small class="text-muted">Administradores</small>
                </div>
            </div>

        </div>

        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold mb-0">Próximos agendamentos</h5>

                <a href="agendamentos.php" class="btn btn-pink btn-sm">
                    Ver todos
                </a>
            </div>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Cliente</th>
                            <th>Serviço</th>
                            <th>Data</th>
                            <th>Horário</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                Nenhum agendamento carregado.
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </div>


        <div class="content-card">

            <h5 class="fw-bold mb-4">Acesso rápido</h5>

            <div class="row g-3">

                <div class="col-md-6 col-lg-3">
                    <a href="agendamentos.php" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-calendar-plus"></i>
                        Agendamentos
                    </a>
                </div>

                <div class="col-md-6 col-lg-3">
                    <a href="usuario_novo.php" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-person-plus"></i>
                        Novo usuário
                    </a>
                </div>

                <div class="col-md-6 col-lg-3">
                    <a href="servico_novo.php" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-plus-circle"></i>
                        Novo serviço
                    </a>
                </div>

                <div class="col-md-6 col-lg-3">
                    <a href="pagamentos.php" class="btn btn-outline-secondary w-100 py-3">
                        <i class="bi bi-cash"></i>
                        Pagamentos
                    </a>
                </div>

            </div>

        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

<script src="../assets/js/inicio.js"></script>

</body>
</html>
