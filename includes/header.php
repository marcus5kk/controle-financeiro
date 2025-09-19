<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="?page=dashboard">
            <i class="fas fa-chart-line me-2"></i>
            Controle Financeiro
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo ($_GET['page'] ?? 'dashboard') === 'dashboard' ? 'active' : ''; ?>" 
                       href="?page=dashboard">
                        <i class="fas fa-tachometer-alt me-1"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'transactions' ? 'active' : ''; ?>" 
                       href="?page=transactions">
                        <i class="fas fa-exchange-alt me-1"></i>
                        Transações
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'accounts' ? 'active' : ''; ?>" 
                       href="?page=accounts">
                        <i class="fas fa-university me-1"></i>
                        Contas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'categories' ? 'active' : ''; ?>" 
                       href="?page=categories">
                        <i class="fas fa-tags me-1"></i>
                        Categorias
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo ($_GET['page'] ?? '') === 'reports' ? 'active' : ''; ?>" 
                       href="?page=reports">
                        <i class="fas fa-chart-bar me-1"></i>
                        Relatórios
                    </a>
                </li>
            </ul>
            
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user me-1"></i>
                        <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <h6 class="dropdown-header">
                                <i class="fas fa-envelope me-1"></i>
                                <?php echo htmlspecialchars($_SESSION['user_email']); ?>
                            </h6>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="#" onclick="showUserProfile()">
                                <i class="fas fa-user-cog me-2"></i>
                                Perfil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="?page=reports">
                                <i class="fas fa-chart-bar me-2"></i>
                                Relatórios
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" id="logout-btn">
                                <i class="fas fa-sign-out-alt me-2"></i>
                                Sair
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Balance Summary Bar -->
<?php
if (isset($_SESSION['user_id'])) {
    require_once 'models/Account.php';
    $account_model = new Account();
    $total_balance = $account_model->getTotalBalance($_SESSION['user_id']);
?>
<div class="bg-light border-bottom py-2">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <small class="text-muted me-3">
                    <i class="fas fa-wallet me-1"></i>
                    Saldo Total: 
                    <strong class="text-<?php echo $total_balance >= 0 ? 'success' : 'danger'; ?>">
                        R$ <?php echo number_format($total_balance, 2, ',', '.'); ?>
                    </strong>
                </small>
                <small class="text-muted">
                    <i class="fas fa-clock me-1"></i>
                    Última atualização: <?php echo date('d/m/Y H:i'); ?>
                </small>
            </div>
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-sm btn-outline-primary me-2" 
                        onclick="window.location.reload()" title="Atualizar dados">
                    <i class="fas fa-sync-alt"></i>
                </button>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="autoRefresh">
                    <label class="form-check-label small text-muted" for="autoRefresh">
                        Auto-atualizar
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>

<!-- User Profile Modal -->
<div class="modal fade" id="profileModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Meu Perfil</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="profile-form">
                <div class="modal-body">
                    <div class="text-center mb-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-user fa-2x text-white"></i>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile-name" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="profile-name" name="name" 
                               value="<?php echo htmlspecialchars($_SESSION['user_name']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile-email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="profile-email" name="email" 
                               value="<?php echo htmlspecialchars($_SESSION['user_email']); ?>" required>
                    </div>
                    
                    <hr>
                    
                    <div class="mb-3">
                        <label for="profile-current-password" class="form-label">Senha Atual</label>
                        <input type="password" class="form-control" id="profile-current-password" 
                               name="current_password" placeholder="Digite sua senha atual para confirmar alterações">
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile-new-password" class="form-label">Nova Senha (opcional)</label>
                        <input type="password" class="form-control" id="profile-new-password" 
                               name="new_password" placeholder="Digite uma nova senha se desejar alterá-la">
                    </div>
                    
                    <div class="mb-3">
                        <label for="profile-confirm-password" class="form-label">Confirmar Nova Senha</label>
                        <input type="password" class="form-control" id="profile-confirm-password" 
                               name="confirm_password" placeholder="Confirme a nova senha">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showUserProfile() {
    new bootstrap.Modal(document.getElementById('profileModal')).show();
}

// Auto-refresh functionality
document.getElementById('autoRefresh').addEventListener('change', function() {
    if (this.checked) {
        window.autoRefreshInterval = setInterval(() => {
            window.location.reload();
        }, 300000); // 5 minutes
        showAlert('Auto-atualização ativada (5 em 5 minutos)', 'info');
    } else {
        if (window.autoRefreshInterval) {
            clearInterval(window.autoRefreshInterval);
        }
        showAlert('Auto-atualização desativada', 'info');
    }
});

// Profile form handling
document.getElementById('profile-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    // Validate new password confirmation
    if (data.new_password && data.new_password !== data.confirm_password) {
        showAlert('As senhas não coincidem', 'danger');
        return;
    }
    
    if (!data.current_password) {
        showAlert('Digite sua senha atual para confirmar as alterações', 'warning');
        return;
    }
    
    // Here you would send the update request to the server
    // For now, just show a message
    showAlert('Funcionalidade de atualização de perfil será implementada em breve', 'info');
});
</script>
