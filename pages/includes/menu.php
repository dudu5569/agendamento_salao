
<aside class="sidebar">

    <h4><i class="bi bi-calendar-check"></i> Meu Sistema</h4>

    <p class="menu-title">Principal</p>

    <a href="inicio.php" class="<?= $paginaAtual === 'inicio' ? 'active' : '' ?>">
        <i class="bi bi-house-door"></i> Dashboard
    </a>

    <a href="agendamentos.php" class="<?= $paginaAtual === 'agendamentos' ? 'active' : '' ?>">
        <i class="bi bi-calendar-event"></i> Agendamentos
    </a>

    <a href="pagamentos.php" class="<?= $paginaAtual === 'pagamentos' ? 'active' : '' ?>">
        <i class="bi bi-cash-coin"></i> Pagamentos
    </a>

    <p class="menu-title">Administração</p>

    <a href="usuarios.php" class="<?= $paginaAtual === 'usuarios' ? 'active' : '' ?>">
        <i class="bi bi-people"></i> Usuários
    </a>

    <a href="servicos.php" class="<?= $paginaAtual === 'servicos' ? 'active' : '' ?>">
        <i class="bi bi-list-check"></i> Serviços
    </a>

    <p class="menu-title">Conta</p>

    <a href="sair.php">
        <i class="bi bi-box-arrow-left"></i> Sair
    </a>

</aside>
