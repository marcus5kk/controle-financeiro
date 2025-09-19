<?php
require_once 'controllers/DashboardController.php';

// Helper function for currency formatting
function formatCurrency($value) {
    return 'R$ ' . number_format($value, 2, ',', '.');
}

$dashboard_controller = new DashboardController();
$dashboard_data = $dashboard_controller->getDashboardData($_SESSION['user_id']);
$monthly_chart = $dashboard_controller->getMonthlyChart($_SESSION['user_id']);
?>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Dashboard</h1>
                <p class="text-muted mb-0">Bem-vindo de volta, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</p>
            </div>
            <div>
                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#quickTransactionModal">
                    <i class="fas fa-plus me-1"></i> Transação Rápida
                </button>
                <button type="button" class="btn btn-outline-secondary" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt me-1"></i> Atualizar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Summary Cards -->
<div class="row mb-4">
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Receitas do Mês</h6>
                        <h3 class="mb-0"><?php echo formatCurrency($dashboard_data['monthly_income']); ?></h3>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Despesas do Mês</h6>
                        <h3 class="mb-0"><?php echo formatCurrency($dashboard_data['monthly_expense']); ?></h3>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-<?php echo $dashboard_data['monthly_balance'] >= 0 ? 'primary' : 'warning'; ?> text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Saldo do Mês</h6>
                        <h3 class="mb-0"><?php echo formatCurrency($dashboard_data['monthly_balance']); ?></h3>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-calculator"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Saldo Total</h6>
                        <h3 class="mb-0"><?php echo formatCurrency($dashboard_data['total_balance']); ?></h3>
                    </div>
                    <div class="fs-1">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Section -->
<?php if (!empty($dashboard_data['low_balance_accounts']) || !empty($dashboard_data['upcoming_bills'])): ?>
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="card-title mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Alertas Importantes
                </h5>
            </div>
            <div class="card-body">
                <?php if (!empty($dashboard_data['low_balance_accounts'])): ?>
                    <div class="alert alert-warning">
                        <h6 class="alert-heading">
                            <i class="fas fa-balance-scale me-1"></i>
                            Contas com Saldo Baixo
                        </h6>
                        <?php foreach ($dashboard_data['low_balance_accounts'] as $account): ?>
                            <div class="mb-1">
                                <strong><?php echo htmlspecialchars($account['name']); ?>:</strong>
                                <span class="text-danger"><?php echo formatCurrency($account['current_balance']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($dashboard_data['upcoming_bills'])): ?>
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-calendar-alt me-1"></i>
                            Próximas Contas a Pagar
                        </h6>
                        <?php foreach (array_slice($dashboard_data['upcoming_bills'], 0, 5) as $bill): ?>
                            <div class="mb-1">
                                <strong><?php echo date('d/m/Y', strtotime($bill['transaction_date'])); ?>:</strong>
                                <?php echo htmlspecialchars($bill['description']); ?>
                                <span class="text-danger">(<?php echo formatCurrency($bill['amount']); ?>)</span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Charts and Recent Transactions -->
<div class="row mb-4">
    <div class="col-lg-8 mobile-chart-hide">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Fluxo de Caixa Mensal</h5>
            </div>
            <div class="card-body">
                <canvas id="monthly-chart" height="100"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4 mobile-full-width">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Transações Recentes</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php if (empty($dashboard_data['recent_transactions'])): ?>
                        <div class="list-group-item text-center text-muted py-4">
                            <i class="fas fa-receipt fa-2x mb-2"></i>
                            <p class="mb-0">Nenhuma transação encontrada</p>
                        </div>
                    <?php else: ?>
                        <?php foreach (array_slice($dashboard_data['recent_transactions'], 0, 8) as $transaction): ?>
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-center mobile-transaction-item">
                                    <div class="mobile-transaction-info">
                                        <div class="mobile-transaction-date">
                                            <small class="text-muted fw-bold"><?php echo date('d/m/Y', strtotime($transaction['transaction_date'])); ?></small>
                                        </div>
                                        <h6 class="mb-1 mobile-transaction-desc"><?php echo htmlspecialchars($transaction['description']); ?></h6>
                                        <p class="mb-1 small text-muted mobile-transaction-meta">
                                            <span class="badge" style="background-color: <?php echo $transaction['category_color']; ?>">
                                                <?php echo htmlspecialchars($transaction['category_name']); ?>
                                            </span>
                                            • <?php echo htmlspecialchars($transaction['account_name']); ?>
                                        </p>
                                    </div>
                                    <div class="text-end mobile-transaction-amount">
                                        <span class="fw-bold text-<?php echo $transaction['type'] === 'income' ? 'success' : 'danger'; ?>">
                                            <?php echo $transaction['type'] === 'income' ? '+' : '-'; ?><?php echo formatCurrency($transaction['amount']); ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <?php if (count($dashboard_data['recent_transactions']) > 0): ?>
                    <div class="card-body border-top">
                        <a href="?page=transactions" class="btn btn-outline-primary btn-sm w-100">
                            Ver Todas as Transações
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick Transaction Modal -->
<div class="modal fade" id="quickTransactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Transação Rápida</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="quick-transaction-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="quick-type" class="form-label">Tipo *</label>
                        <select class="form-select" id="quick-type" name="type" required>
                            <option value="">Selecione o tipo</option>
                            <option value="income">Receita</option>
                            <option value="expense">Despesa</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick-account" class="form-label">Conta *</label>
                        <select class="form-select" id="quick-account" name="account_id" required>
                            <option value="">Carregando...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick-category" class="form-label">Categoria *</label>
                        <select class="form-select" id="quick-category" name="category_id" required>
                            <option value="">Carregando...</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick-amount" class="form-label">Valor *</label>
                        <input type="number" class="form-control" id="quick-amount" name="amount" step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick-description" class="form-label">Descrição *</label>
                        <input type="text" class="form-control" id="quick-description" name="description" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="quick-date" class="form-label">Data *</label>
                        <input type="date" class="form-control" id="quick-date" name="transaction_date" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar Transação</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Dashboard specific JavaScript
document.addEventListener('DOMContentLoaded', function() {
    loadQuickTransactionData();
    initializeMonthlyChart();
    
    // Set default date to today
    document.getElementById('quick-date').value = new Date().toISOString().split('T')[0];
});

function loadQuickTransactionData() {
    // Load accounts
    fetch('api/accounts.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('quick-account');
                select.innerHTML = '<option value="">Selecione a conta</option>';
                data.data.forEach(account => {
                    const option = new Option(account.name, account.id);
                    select.appendChild(option);
                });
            }
        });
    
    // Load categories
    fetch('api/categories.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const select = document.getElementById('quick-category');
                select.innerHTML = '<option value="">Selecione a categoria</option>';
                data.data.forEach(category => {
                    const option = new Option(category.name, category.id);
                    select.appendChild(option);
                });
            }
        });
}

function initializeMonthlyChart() {
    const ctx = document.getElementById('monthly-chart').getContext('2d');
    const monthlyData = <?php echo json_encode($monthly_chart); ?>;
    
    // Detectar se é mobile
    const isMobile = window.innerWidth <= 768;
    
    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: monthlyData.map(item => item.month_name),
            datasets: [{
                label: 'Receitas',
                data: monthlyData.map(item => item.income),
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'Despesas',
                data: monthlyData.map(item => item.expense),
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1
            }, {
                label: 'Saldo',
                data: monthlyData.map(item => item.balance),
                borderColor: 'rgb(54, 162, 235)',
                backgroundColor: 'rgba(54, 162, 235, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: !isMobile,
            aspectRatio: isMobile ? 1.5 : 2,
            plugins: {
                title: {
                    display: true,
                    text: 'Fluxo de Caixa - <?php echo date('Y'); ?>',
                    font: {
                        size: isMobile ? 14 : 16
                    }
                },
                legend: {
                    position: 'top',
                    labels: {
                        font: {
                            size: isMobile ? 12 : 14
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        },
                        callback: function(value) {
                            return isMobile ? 'R$ ' + value.toLocaleString('pt-BR', {notation: 'compact'}) : 'R$ ' + value.toLocaleString('pt-BR');
                        }
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: isMobile ? 10 : 12
                        }
                    }
                }
            },
            elements: {
                point: {
                    radius: isMobile ? 3 : 4,
                    hoverRadius: isMobile ? 4 : 6
                },
                line: {
                    borderWidth: isMobile ? 2 : 2
                }
            }
        }
    });
    
    // Listener para redimensionamento
    if (isMobile) {
        window.addEventListener('resize', function() {
            chart.resize();
        });
    }
}

// Handle quick transaction form
document.getElementById('quick-transaction-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    fetch('api/transactions.php?action=create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(data => {
        showAlert(data.message, data.success ? 'success' : 'danger');
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('quickTransactionModal')).hide();
            this.reset();
            document.getElementById('quick-date').value = new Date().toISOString().split('T')[0];
            // Reload page to update dashboard
            setTimeout(() => window.location.reload(), 1000);
        }
    });
});

// Reset modal when hidden
document.getElementById('quickTransactionModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('quick-transaction-form').reset();
    document.getElementById('quick-date').value = new Date().toISOString().split('T')[0];
});
</script>
