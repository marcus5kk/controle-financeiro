<div class="login-container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="card shadow">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <i class="fas fa-chart-line fa-3x text-primary mb-3"></i>
                        <h3>Controle Financeiro</h3>
                        <p class="text-muted">Faça login ou crie sua conta</p>
                    </div>
                    
                    <div id="alert-container"></div>
                    
                    <!-- Login Form -->
                    <form id="login-form">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100" id="login-btn">
                            <i class="fas fa-sign-in-alt me-1"></i> Entrar
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="mb-2">Não tem uma conta?</p>
                        <button type="button" class="btn btn-outline-secondary" onclick="toggleForms()">
                            <i class="fas fa-user-plus me-1"></i> Criar Conta
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Register Form (Hidden by default) -->
            <div class="card shadow mt-3" id="register-card" style="display: none;">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h4>Criar Nova Conta</h4>
                        <p class="text-muted">Preencha os dados abaixo</p>
                    </div>
                    
                    <form id="register-form">
                        <div class="mb-3">
                            <label for="reg-name" class="form-label">Nome Completo</label>
                            <input type="text" class="form-control" id="reg-name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="reg-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="reg-email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="reg-password" class="form-label">Senha</label>
                            <input type="password" class="form-control" id="reg-password" name="password" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label for="reg-password-confirm" class="form-label">Confirmar Senha</label>
                            <input type="password" class="form-control" id="reg-password-confirm" name="password_confirm" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100" id="register-btn">
                            <i class="fas fa-user-plus me-1"></i> Criar Conta
                        </button>
                    </form>
                    
                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-link" onclick="toggleForms()">
                            Voltar ao Login
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleForms() {
    const registerCard = document.getElementById('register-card');
    if (registerCard.style.display === 'none') {
        registerCard.style.display = 'block';
        registerCard.scrollIntoView({behavior: 'smooth'});
    } else {
        registerCard.style.display = 'none';
    }
}
</script>
