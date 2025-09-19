<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Categorias</h1>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#categoryModal">
                <i class="fas fa-plus me-1"></i> Nova Categoria
            </button>
        </div>
    </div>
</div>

<!-- Categories Grid -->
<div class="row" id="categories-grid">
    <!-- Categories will be loaded here -->
</div>

<!-- Category Modal -->
<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="categoryModalLabel">Nova Categoria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="category-form">
                <div class="modal-body">
                    <input type="hidden" id="category-id" name="id">
                    
                    <div class="mb-3">
                        <label for="category-name" class="form-label">Nome *</label>
                        <input type="text" class="form-control" id="category-name" name="name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category-description" class="form-label">Descrição</label>
                        <textarea class="form-control" id="category-description" name="description" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="category-color" class="form-label">Cor</label>
                        <input type="color" class="form-control form-control-color" id="category-color" name="color" value="#6c757d">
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
let currentCategories = [];

document.addEventListener('DOMContentLoaded', function() {
    loadCategories();
});

function loadCategories() {
    fetch('api/categories.php?action=list')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                currentCategories = data.data;
                displayCategories(data.data);
            }
        })
        .catch(error => {
            console.error('Error loading categories:', error);
        });
}

function displayCategories(categories) {
    const grid = document.getElementById('categories-grid');
    
    if (!categories || categories.length === 0) {
        grid.innerHTML = '<div class="col-12"><div class="alert alert-info">Nenhuma categoria encontrada</div></div>';
        return;
    }
    
    grid.innerHTML = categories.map(category => `
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div class="d-flex align-items-center">
                            <div class="category-color-indicator me-3" style="background-color: ${category.color}"></div>
                            <div>
                                <h5 class="card-title mb-0">${category.name}</h5>
                                ${category.description ? `<p class="card-text text-muted small mb-0">${category.description}</p>` : ''}
                            </div>
                        </div>
                        ${category.user_id ? `
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#" onclick="editCategory(${category.id})">
                                    <i class="fas fa-edit me-1"></i> Editar
                                </a></li>
                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteCategory(${category.id})">
                                    <i class="fas fa-trash me-1"></i> Excluir
                                </a></li>
                            </ul>
                        </div>
                        ` : '<small class="text-muted">Padrão</small>'}
                    </div>
                </div>
            </div>
        </div>
    `).join('');
}

function editCategory(id) {
    const category = currentCategories.find(c => c.id == id);
    if (!category) return;
    
    document.getElementById('category-id').value = category.id;
    document.getElementById('category-name').value = category.name;
    document.getElementById('category-description').value = category.description || '';
    document.getElementById('category-color').value = category.color;
    
    document.getElementById('categoryModalLabel').textContent = 'Editar Categoria';
    new bootstrap.Modal(document.getElementById('categoryModal')).show();
}

function deleteCategory(id) {
    if (!confirm('Tem certeza que deseja excluir esta categoria?')) {
        return;
    }
    
    fetch('api/categories.php?action=delete', {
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
            loadCategories();
        }
    });
}

// Handle form submission
document.getElementById('category-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const data = Object.fromEntries(formData);
    
    const action = data.id ? 'update' : 'create';
    
    fetch(`api/categories.php?action=${action}`, {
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
            bootstrap.Modal.getInstance(document.getElementById('categoryModal')).hide();
            this.reset();
            loadCategories();
        }
    });
});

// Reset modal when hidden
document.getElementById('categoryModal').addEventListener('hidden.bs.modal', function() {
    document.getElementById('category-form').reset();
    document.getElementById('category-id').value = '';
    document.getElementById('categoryModalLabel').textContent = 'Nova Categoria';
    document.getElementById('category-color').value = '#6c757d';
});
</script>
