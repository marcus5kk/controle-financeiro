<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Transações</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#transactionModal">
                <i class="fas fa-plus me-1"></i> Nova Transação
            </button>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form id="filter-form" class="row g-3">
            <div class="col-12 col-md-6 col-lg-2">
                <label for="filter-type" class="form-label">Tipo</label>
                <select class="form-select" id="filter-type" name="type">
                    <option value="">Todos</option>
                    <option value="income">Receita</option>
                    <option value="expense">Despesa</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label for="filter-account" class="form-label">Conta</label>
                <select class="form-select" id="filter-account" name="account_id">
                    <option value="">Todas as Contas</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-3">
                <label for="filter-category" class="form-label">Categoria</label>
                <select class="form-select" id="filter-category" name="category_id">
                    <option value="">Todas as Categorias</option>
                </select>
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label for="filter-date-from" class="form-label">De</label>
                <input type="date" class="form-control" id="filter-date-from" name="date_from">
            </div>
            <div class="col-12 col-md-6 col-lg-2">
                <label for="filter-date-to" class="form-label">Até</label>
                <input type="date" class="form-control" id="filter-date-to" name="date_to">
            </div>
            <div class="col-12 mt-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-sm-fill">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                    <button type="button" class="btn btn-secondary flex-sm-fill" onclick="clearFilters()">
                        <i class="fas fa-times"></i> Limpar
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Transactions Table -->
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="transactions-table">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Descrição</th>
                        <th class="d-none d-md-table-cell">Categoria</th>
                        <th class="d-none d-lg-table-cell">Conta</th>
                        <th class="d-none d-sm-table-cell">Tipo</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Transactions will be loaded here -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Transaction Modal -->
<div class="modal fade" id="transactionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="transactionModalLabel">Nova Transação</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="transaction-form">
                <div class="modal-body">
                    <input type="hidden" id="transaction-id" name="id">
                    
                    <div class="mb-3">
                        <label for="transaction-type" class="form-label">Tipo *</label>
                        <select class="form-select" id="transaction-type" name="type" required>
                            <option value="">Selecione o tipo</option>
                            <option value="income">Receita</option>
                            <option value="expense">Despesa</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction-account" class="form-label">Conta *</label>
                        <select class="form-select" id="transaction-account" name="account_id" required>
                            <option value="">Selecione a conta</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction-category" class="form-label">Categoria *</label>
                        <select class="form-select" id="transaction-category" name="category_id" required>
                            <option value="">Selecione a categoria</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction-amount" class="form-label">Valor *</label>
                        <input type="number" class="form-control" id="transaction-amount" name="amount" step="0.01" min="0" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction-description" class="form-label">Descrição *</label>
                        <input type="text" class="form-control" id="transaction-description" name="description" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="transaction-date" class="form-label">Data *</label>
                        <input type="date" class="form-control" id="transaction-date" name="transaction_date" required>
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
let currentTransactions = [];

document.addEventListener('DOMContentLoaded', function() {
    loadAccounts();
    loadCategories();
    loadTransactions();
    
    // Set default date to today
    document.getElementById('transaction-date').value = new Date().toISOString().split('T')[0];
    
    // Filter change events
    document.querySelectorAll('#filter-form select, #filter-form input').forEach(element => {
        element.addEventListener('change', loadTransactions);
    });
});

function loadAccounts() {
    fetch('api/accounts.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const selects = [
                    document.getElementById('filter-account'),
                    document.getElementById('transaction-account')
                ];
                
                selects.forEach(select => {
                    // Keep the first option
                    const firstOption = select.firstElementChild;
                    select.innerHTML = '';
                    select.appendChild(firstOption);
                    
                    data.data.forEach(account => {
                        const option = new Option(account.name, account.id);
                        select.appendChild(option);
                    });
                });
            }
        });
}

function loadCategories() {
    fetch('api/categories.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const selects = [
                    document.getElementById('filter-category'),
                    document.getElementById('transaction-category')
                ];
                
                selects.forEach(select => {
                    // Keep the first option
                    const firstOption = select.firstElementChild;
                    select.innerHTML = '';
                    select.appendChild(firstOption);
                    
                    data.data.forEach(category => {
                        const option = new Option(category.name, category.id);
                        select.appendChild(option);
                    });
                });
            }
        });
}

function loadTransactions() {
    const formData = new FormData(document.getElementById('filter-form'));
    const params = new URLSearchParams(formData);
    
    fetch(`api/transactions.php?action=list&${params}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentTransactions = data.data;
                displayTransactions(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading transactions:', error);
        });
}

function displayTransactions(transactions) {
    const tbody = document.querySelector('#transactions-table tbody');
    
    if (!transactions || transactions.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted">Nenhuma transação encontrada</td></tr>';
        return;
    }
    
    tbody.innerHTML = transactions.map(transaction => `
        <tr>
            <td>
                <div class="d-block">${formatDate(transaction.transaction_date)}</div>
                <small class="text-muted d-md-none">
                    <span class="badge" style="background-color: ${transaction.category_color}; font-size: 0.7em;">
                        ${transaction.category_name}
                    </span>
                </small>
            </td>
            <td>
                <div class="fw-bold">${transaction.description}</div>
                <small class="text-muted d-lg-none">${transaction.account_name}</small>
            </td>
            <td class="d-none d-md-table-cell">
                <span class="badge" style="background-color: ${transaction.category_color}">
                    ${transaction.category_name}
                </span>
            </td>
            <td class="d-none d-lg-table-cell">${transaction.account_name}</td>
            <td class="d-none d-sm-table-cell">
                <span class="badge ${transaction.type === 'income' ? 'bg-success' : 'bg-danger'}">
                    ${transaction.type === 'income' ? 'Receita' : 'Despesa'}
                </span>
            </td>
            <td class="text-end">
                <div class="fw-bold ${transaction.type === 'income' ? 'text-success' : 'text-danger'}">
                    ${transaction.type === 'income' ? '+' : '-'}${formatCurrency(transaction.amount)}
                </div>
                <small class="text-muted d-sm-none">${transaction.type === 'income' ? 'Receita' : 'Despesa'}</small>
            </td>
            <td>
                <div class="btn-group" role="group">
                    <button class="btn btn-sm btn-outline-primary" onclick="editTransaction(${transaction.id})" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteTransaction(${transaction.id})" title="Excluir">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join('');
}

function editTransaction(id) {
    const transaction = currentTransactions.find(t => t.id == id);
    if (!transaction) return;
    
    document.getElementById('transaction-id').value = transaction.id;
    document.getElementById('transaction-type').value = transaction.type;
    document.getElementById('transaction-account').value = transaction.account_id;
    document.getElementById('transaction-category').value = transaction.category_id;
    document.getElementById('transaction-amount').value = transaction.amount;
    document.getElementById('transaction-description').value = transaction.description;
    document.getElementById('transaction-date').value = transaction.transaction_date;
    
    document.getElementById('transactionModalLabel').textContent = 'Editar Transação';
    new bootstrap.Modal(document.getElementById('transactionModal')).show();
}

function deleteTransaction(id) {
    if (!confirm('Tem certeza que deseja excluir esta transação?')) {
        return;
    }
    
    fetch('api/transactions.php?action=delete', {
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
            loadTransactions();
        }
    });
}

// Handle form submission
document.getElementById('transaction-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    const action = data.id ? 'update' : 'create';
    
    fetch(`api/transactions.php?action=${action}`, {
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
            bootstrap.Modal.getInstance(document.getElementById('transactionModal')).hide();
            this.reset();
            document.getElementById('transaction-date').value = new Date().toISOString().split('T')[0];
            loadTransactions();
        }
    });
});

// Reset modal when hidden
document.getElementById('transactionModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('transaction-form').reset();
    document.getElementById('transaction-id').value = '';
    document.getElementById('transactionModalLabel').textContent = 'Nova Transação';
    document.getElementById('transaction-date').value = new Date().toISOString().split('T')[0];
});
</script>
