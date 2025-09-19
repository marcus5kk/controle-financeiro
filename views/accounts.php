<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Contas</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#accountModal">
                <i class="fas fa-plus me-1"></i> Nova Conta
            </button>
        </div>
    </div>
</div>

<!-- Accounts Grid -->
<div class="row" id="accounts-grid">
    <!-- Accounts will be loaded here -->
</div>

<!-- Account Modal -->
<div class="modal fade" id="accountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accountModalLabel">Nova Conta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="account-form">
                <div class="modal-body">
                    <input type="hidden" id="account-id" name="id">
                    
                    <div class="mb-3">
                        <label for="account-name" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="account-name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="account-type" class="form-label">Tipo *</label>
                        <select class="form-select" id="account-type" name="type" required>
                            <option value="">Selecione o tipo</option>
                            <option value="checking">Conta Corrente</option>
                            <option value="savings">Conta Poupança</option>
                            <option value="credit_card">Cartão de Crédito</option>
                            <option value="digital_wallet">Carteira Digital</option>
                            <option value="cash">Dinheiro em Espécie</option>
                        </select>
                    </div>
                    
                    
                    <div class="mb-3">
                        <label for="account-current-balance" class="form-label">Saldo Atual</label>
                        <input type="number" class="form-control" id="account-current-balance" name="initial_balance" step="0.01" value="0.00">
                        <div class="form-text">Digite o valor que você já tem nesta conta</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="account-description" class="form-label">Descrição</label>
                        <textarea class="form-control" id="account-description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let currentAccounts = [];

document.addEventListener('DOMContentLoaded', function() {
    loadAccounts();
});

function loadAccounts() {
    fetch('api/accounts.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentAccounts = data.data;
                displayAccounts(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading accounts:', error);
        });
}

function displayAccounts(accounts) {
    const grid = document.getElementById('accounts-grid');
    
    if (!accounts || accounts.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-info">Nenhuma conta encontrada</div></div>';
        return;
    }
    
    grid.innerHTML = accounts.map(account => `
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">${account.name}</h5>
                            <p class="card-text text-muted small mb-2">${getAccountTypeName(account.type)}</p>
                            <div class="d-flex justify-content-between">
                                <small class="text-muted">Saldo Atual:</small>
                                <strong class="text-${account.calculated_balance >= 0 ? 'success' : 'danger'}">
                                    ${formatCurrency(account.calculated_balance)}
                                </strong>
                            </div>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="editAccount(${account.id})">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </a></li>
                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteAccount(${account.id})">
                                    <i class="fas fa-trash me-1"></i> Excluir
                                </a></li>
                            </ul>
                        </div>
                    </div>
                    ${account.description ? `<p class="card-text small">${account.description}</p>` : ''}
                </div>
            </div>
        </div>
    `).join('');
}

function editAccount(id) {
    const account = currentAccounts.find(a => a.id == id);
    if (!account) return;
    
    document.getElementById('account-id').value = account.id;
    document.getElementById('account-name').value = account.name;
    document.getElementById('account-type').value = account.type;
    document.getElementById('account-current-balance').value = account.initial_balance;
    document.getElementById('account-description').value = account.description || '';
    
    document.getElementById('accountModalLabel').textContent = 'Editar Conta';
    new bootstrap.Modal(document.getElementById('accountModal')).show();
}

function deleteAccount(id) {
    if (!confirm('Tem certeza que deseja excluir esta conta?')) {
        return;
    }
    
    fetch('api/accounts.php?action=delete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ id: id })
    })
    .then(response => response.json())
    .then(data => {
        showAlert(data.message, data.success ? 'success' : 'danger');
        if (data.success) {
            loadAccounts();
        }
    });
}

// Handle form submission
document.getElementById('account-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    const action = data.id ? 'update' : 'create';
    
    fetch(`api/accounts.php?action=${action}`, {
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
            bootstrap.Modal.getInstance(document.getElementById('accountModal')).hide();
            this.reset();
            loadAccounts();
        }
    });
});

// Reset modal when hidden
document.getElementById('accountModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('account-form').reset();
    document.getElementById('account-id').value = '';
    document.getElementById('accountModalLabel').textContent = 'Nova Conta';
});
</script>
