<footer class="bg-dark text-light py-2 mt-5">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-md-6">
                <p class="text-light small mb-0">
                    Desenvolvido por 
                    <a href="https://www.mvsites.com.br" target="_blank" class="text-white text-decoration-none">
                        <strong>MV Sites</strong>
                    </a>
                </p>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="d-flex justify-content-md-end gap-2">
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="showSystemInfo()" title="Informações do Sistema">
                        <i class="fas fa-info-circle me-1"></i> Informações do Sistema
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="showHelp()" title="Central de Ajuda">
                        <i class="fas fa-question-circle me-1"></i> Central de Ajuda
                    </button>
                    <button type="button" class="btn btn-outline-light btn-sm" onclick="showKeyboardShortcuts()" title="Atalhos do Teclado">
                        <i class="fas fa-keyboard me-1"></i> Atalhos do Teclado
                    </button>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- System Info Modal -->
<div class="modal fade" id="systemInfoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle me-2"></i>
                    Informações do Sistema
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-4"><strong>Versão:</strong></div>
                    <div class="col-sm-8"><?php echo APP_VERSION ?? '1.0'; ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>PHP:</strong></div>
                    <div class="col-sm-8"><?php echo PHP_VERSION; ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>Banco de Dados:</strong></div>
                    <div class="col-sm-8"><?php 
                        $db = new Database();
                        echo strtoupper($db->getDriver());
                    ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>Timezone:</strong></div>
                    <div class="col-sm-8"><?php echo date_default_timezone_get(); ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>Sessão:</strong></div>
                    <div class="col-sm-8"><?php echo session_id(); ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>Usuário:</strong></div>
                    <div class="col-sm-8"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'N/A'); ?></div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>Login:</strong></div>
                    <div class="col-sm-8"><?php echo date('d/m/Y H:i:s'); ?></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Help Modal -->
<div class="modal fade" id="helpModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-question-circle me-2"></i>
                    Central de Ajuda
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="accordion" id="helpAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#help1">
                                Como cadastrar uma nova transação?
                            </button>
                        </h2>
                        <div id="help1" class="accordion-collapse collapse show" data-bs-parent="#helpAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Vá até a seção "Transações"</li>
                                    <li>Clique no botão "Nova Transação"</li>
                                    <li>Preencha os campos obrigatórios: tipo, conta, categoria, valor, descrição e data</li>
                                    <li>Clique em "Salvar"</li>
                                </ol>
                                <p class="text-muted small">
                                    Dica: Você também pode usar o botão "Transação Rápida" no Dashboard para agilizar o processo.
                                </p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help2">
                                Como criar categorias personalizadas?
                            </button>
                        </h2>
                        <div id="help2" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Acesse a seção "Categorias"</li>
                                    <li>Clique em "Nova Categoria"</li>
                                    <li>Digite o nome da categoria</li>
                                    <li>Adicione uma descrição (opcional)</li>
                                    <li>Escolha uma cor para identificação</li>
                                    <li>Salve a categoria</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#help3">
                                Como imprimir relatórios?
                            </button>
                        </h2>
                        <div id="help3" class="accordion-collapse collapse" data-bs-parent="#helpAccordion">
                            <div class="accordion-body">
                                <ol>
                                    <li>Vá até a seção "Relatórios"</li>
                                    <li>Gere o relatório desejado</li>
                                    <li>Clique no botão "Imprimir"</li>
                                    <li>Uma nova janela abrirá com o relatório formatado</li>
                                    <li>Use Ctrl+P ou clique em imprimir no navegador</li>
                                </ol>
                                <p class="text-muted small">
                                    O relatório será formatado profissionalmente com cabeçalho, 
                                    resumo e dados detalhados.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<!-- Keyboard Shortcuts Modal -->
<div class="modal fade" id="keyboardModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-keyboard me-2"></i>
                    Atalhos do Teclado
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Atalho</th>
                                <th>Função</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>D</kbd></td>
                                <td>Ir para Dashboard</td>
                            </tr>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>T</kbd></td>
                                <td>Ir para Transações</td>
                            </tr>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>C</kbd></td>
                                <td>Ir para Contas</td>
                            </tr>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>G</kbd></td>
                                <td>Ir para Categorias</td>
                            </tr>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>R</kbd></td>
                                <td>Ir para Relatórios</td>
                            </tr>
                            <tr>
                                <td><kbd>Alt</kbd> + <kbd>N</kbd></td>
                                <td>Nova Transação</td>
                            </tr>
                            <tr>
                                <td><kbd>F5</kbd></td>
                                <td>Atualizar página</td>
                            </tr>
                            <tr>
                                <td><kbd>Esc</kbd></td>
                                <td>Fechar modais</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
function showSystemInfo() {
    new bootstrap.Modal(document.getElementById('systemInfoModal')).show();
}

function showHelp() {
    new bootstrap.Modal(document.getElementById('helpModal')).show();
}

function showKeyboardShortcuts() {
    new bootstrap.Modal(document.getElementById('keyboardModal')).show();
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.altKey) {
        switch(e.key.toLowerCase()) {
            case 'd':
                e.preventDefault();
                window.location.href = '?page=dashboard';
                break;
            case 't':
                e.preventDefault();
                window.location.href = '?page=transactions';
                break;
            case 'c':
                e.preventDefault();
                window.location.href = '?page=accounts';
                break;
            case 'g':
                e.preventDefault();
                window.location.href = '?page=categories';
                break;
            case 'r':
                e.preventDefault();
                window.location.href = '?page=reports';
                break;
            case 'n':
                e.preventDefault();
                const quickTransactionModal = document.getElementById('quickTransactionModal');
                if (quickTransactionModal) {
                    new bootstrap.Modal(quickTransactionModal).show();
                }
                break;
        }
    }
    
    // Close modals with Escape key
    if (e.key === 'Escape') {
        const openModals = document.querySelectorAll('.modal.show');
        openModals.forEach(modal => {
            const instance = bootstrap.Modal.getInstance(modal);
            if (instance) {
                instance.hide();
            }
        });
    }
});

// Show current page indicator
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = new URLSearchParams(window.location.search).get('page') || 'dashboard';
    const pageTitle = {
        'dashboard': 'Dashboard',
        'transactions': 'Transações',
        'accounts': 'Contas',
        'categories': 'Categorias',
        'reports': 'Relatórios'
    };
    
    if (pageTitle[currentPage]) {
        document.title = `${pageTitle[currentPage]} - Controle Financeiro`;
    }
});
</script>
