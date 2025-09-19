<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Relatórios</h1>
    </div>
</div>

<!-- Report Controls -->
<div class="card mb-4">
    <div class="card-body">
        <form id="report-controls" class="row g-3">
            <div class="col-md-3">
                <label for="report-year" class="form-label">Ano</label>
                <select class="form-select" id="report-year" name="year">
                    <!-- Years will be populated by JavaScript -->
                </select>
            </div>
            <div class="col-md-3">
                <label for="report-type" class="form-label">Tipo de Relatório</label>
                <select class="form-select" id="report-type" name="type">
                    <option value="monthly">Mensal</option>
                    <option value="category">Por Categoria</option>
                    <option value="account">Por Conta</option>
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="button" class="btn btn-primary me-2" onclick="generateReport()">
                    <i class="fas fa-chart-bar me-1"></i> Gerar Relatório
                </button>
                <button type="button" class="btn btn-success" onclick="printReport()">
                    <i class="fas fa-print me-1"></i> Imprimir
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Report Results -->
<div class="row" id="report-results">
    <div class="col-md-8 mobile-chart-hide">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Gráfico</h5>
            </div>
            <div class="card-body">
                <canvas id="report-chart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4 mobile-full-width">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Resumo</h5>
            </div>
            <div class="card-body">
                <div id="report-summary">
                    <p class="text-muted text-center">Selecione os filtros e clique em "Gerar Relatório"</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detailed Report Table -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Detalhamento</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="report-table">
                <thead>
                    <tr id="report-table-header">
                        <!-- Headers will be set based on report type -->
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="100%" class="text-center text-muted">
                            Selecione os filtros e clique em "Gerar Relatório"
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
let currentChart = null;

document.addEventListener('DOMContentLoaded', function() {
    populateYears();
    
    // Generate initial report
    setTimeout(generateReport, 100);
});

function populateYears() {
    const yearSelect = document.getElementById('report-year');
    const currentYear = new Date().getFullYear();
    
    for (let year = currentYear; year >= currentYear - 5; year--) {
        const option = new Option(year, year);
        if (year === currentYear) option.selected = true;
        yearSelect.appendChild(option);
    }
}

function generateReport() {
    const year = document.getElementById('report-year').value;
    const type = document.getElementById('report-type').value;
    
    fetch(`api/reports.php?action=generate&year=${year}&type=${type}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayReport(data.data, type);
            } else {
                showAlert('Erro ao gerar relatório: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            console.error('Error generating report:', error);
            showAlert('Erro ao carregar dados do relatório', 'danger');
        });
}

function displayReport(data, type) {
    displayChart(data, type);
    displaySummary(data, type);
    displayTable(data, type);
}

function displayChart(data, type) {
    const ctx = document.getElementById('report-chart').getContext('2d');
    
    // Destroy existing chart
    if (currentChart) {
        currentChart.destroy();
    }
    
    let chartData, chartOptions;
    
    switch (type) {
        case 'monthly':
            chartData = {
                labels: data.chart.labels,
                datasets: [{
                    label: 'Receitas',
                    data: data.chart.income,
                    backgroundColor: 'rgba(75, 192, 192, 0.8)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1
                }, {
                    label: 'Despesas',
                    data: data.chart.expenses,
                    backgroundColor: 'rgba(255, 99, 132, 0.8)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1
                }]
            };
            chartOptions = {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Receitas vs Despesas Mensais'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            };
            currentChart = new Chart(ctx, {
                type: 'bar',
                data: chartData,
                options: chartOptions
            });
            break;
            
        case 'category':
        case 'account':
            chartData = {
                labels: data.chart.labels,
                datasets: [{
                    label: 'Valores',
                    data: data.chart.values,
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.8)',
                        'rgba(54, 162, 235, 0.8)',
                        'rgba(255, 205, 86, 0.8)',
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(153, 102, 255, 0.8)',
                        'rgba(255, 159, 64, 0.8)'
                    ]
                }]
            };
            chartOptions = {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: type === 'category' ? 'Gastos por Categoria' : 'Saldos por Conta'
                    }
                }
            };
            currentChart = new Chart(ctx, {
                type: 'doughnut',
                data: chartData,
                options: chartOptions
            });
            break;
    }
}

function displaySummary(data, type) {
    const summaryContainer = document.getElementById('report-summary');
    
    let summaryHtml = '';
    
    switch (type) {
        case 'monthly':
            summaryHtml = `
                <div class="mb-3">
                    <strong>Total de Receitas:</strong><br>
                    <span class="text-success fs-5">${formatCurrency(data.summary.total_income)}</span>
                </div>
                <div class="mb-3">
                    <strong>Total de Despesas:</strong><br>
                    <span class="text-danger fs-5">${formatCurrency(data.summary.total_expenses)}</span>
                </div>
                <div class="mb-3">
                    <strong>Saldo Final:</strong><br>
                    <span class="text-${data.summary.net_balance >= 0 ? 'success' : 'danger'} fs-5">
                        ${formatCurrency(data.summary.net_balance)}
                    </span>
                </div>
            `;
            break;
            
        case 'category':
            const topCategory = data.details[0];
            summaryHtml = `
                <div class="mb-3">
                    <strong>Total de Categorias:</strong><br>
                    <span class="fs-5">${data.details.length}</span>
                </div>
                ${topCategory ? `
                <div class="mb-3">
                    <strong>Categoria com Maior Gasto:</strong><br>
                    <span class="fs-6">${topCategory.name}</span><br>
                    <span class="text-danger fs-5">${formatCurrency(topCategory.total)}</span>
                </div>
                ` : ''}
            `;
            break;
            
        case 'account':
            const totalBalance = data.details.reduce((sum, account) => sum + parseFloat(account.balance), 0);
            summaryHtml = `
                <div class="mb-3">
                    <strong>Total de Contas:</strong><br>
                    <span class="fs-5">${data.details.length}</span>
                </div>
                <div class="mb-3">
                    <strong>Saldo Total:</strong><br>
                    <span class="text-${totalBalance >= 0 ? 'success' : 'danger'} fs-5">
                        ${formatCurrency(totalBalance)}
                    </span>
                </div>
            `;
            break;
    }
    
    summaryContainer.innerHTML = summaryHtml;
}

function displayTable(data, type) {
    const tableHeader = document.getElementById('report-table-header');
    const tableBody = document.querySelector('#report-table tbody');
    
    let headerHtml = '';
    let bodyHtml = '';
    
    switch (type) {
        case 'monthly':
            headerHtml = '<th>Mês</th><th>Receitas</th><th>Despesas</th><th>Saldo</th>';
            bodyHtml = data.details.map(item => `
                <tr>
                    <td>${item.month_name}</td>
                    <td class="text-success">${formatCurrency(item.income)}</td>
                    <td class="text-danger">${formatCurrency(item.expenses)}</td>
                    <td class="text-${item.balance >= 0 ? 'success' : 'danger'}">
                        ${formatCurrency(item.balance)}
                    </td>
                </tr>
            `).join('');
            break;
            
        case 'category':
            headerHtml = '<th>Categoria</th><th>Transações</th><th>Total</th><th>%</th>';
            const totalAmount = data.details.reduce((sum, item) => sum + parseFloat(item.total), 0);
            bodyHtml = data.details.map(item => `
                <tr>
                    <td>
                        <span class="badge" style="background-color: ${item.color}">${item.name}</span>
                    </td>
                    <td>${item.transaction_count}</td>
                    <td class="text-danger">${formatCurrency(item.total)}</td>
                    <td>${((parseFloat(item.total) / totalAmount) * 100).toFixed(1)}%</td>
                </tr>
            `).join('');
            break;
            
        case 'account':
            headerHtml = '<th>Conta</th><th>Tipo</th><th>Saldo Inicial</th><th>Saldo Atual</th>';
            bodyHtml = data.details.map(item => `
                <tr>
                    <td>${item.name}</td>
                    <td>${getAccountTypeName(item.type)}</td>
                    <td>${formatCurrency(item.initial_balance)}</td>
                    <td class="text-${item.balance >= 0 ? 'success' : 'danger'}">
                        ${formatCurrency(item.balance)}
                    </td>
                </tr>
            `).join('');
            break;
    }
    
    tableHeader.innerHTML = headerHtml;
    tableBody.innerHTML = bodyHtml || '<tr><td colspan="100%" class="text-center text-muted">Nenhum dado encontrado</td></tr>';
}

function printReport() {
    // Cria uma nova janela para impressão
    const printWindow = window.open('', '_blank');
    
    // Obtém o conteúdo atual do relatório
    const reportContent = document.querySelector('.container-fluid').cloneNode(true);
    
    // Remove elementos que não devem aparecer na impressão
    const sidebar = reportContent.querySelector('.sidebar');
    if (sidebar) sidebar.remove();
    
    const buttons = reportContent.querySelectorAll('button');
    buttons.forEach(btn => btn.remove());
    
    const forms = reportContent.querySelectorAll('form');
    forms.forEach(form => form.remove());
    
    // Obtém informações do relatório atual
    const year = document.getElementById('report-year').value;
    const type = document.getElementById('report-type').selectedOptions[0].text;
    const date = new Date().toLocaleDateString('pt-BR');
    
    // HTML da página de impressão
    const printHTML = `
        <!DOCTYPE html>
        <html>
        <head>
            <title>Relatório Financeiro - ${type} ${year}</title>
            <style>
                body { 
                    font-family: Arial, sans-serif; 
                    margin: 20px;
                    color: #333;
                }
                .header {
                    text-align: center;
                    border-bottom: 2px solid #333;
                    padding-bottom: 20px;
                    margin-bottom: 30px;
                }
                .company-name {
                    font-size: 24px;
                    font-weight: bold;
                    margin-bottom: 10px;
                }
                .report-info {
                    font-size: 16px;
                    color: #666;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin: 20px 0;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                }
                th {
                    background-color: #f8f9fa;
                    font-weight: bold;
                }
                .text-success { color: #28a745; }
                .text-danger { color: #dc3545; }
                .summary-box {
                    border: 1px solid #ddd;
                    padding: 15px;
                    margin: 20px 0;
                    background-color: #f8f9fa;
                }
                .footer {
                    margin-top: 40px;
                    padding-top: 20px;
                    border-top: 1px solid #ddd;
                    text-align: center;
                    font-size: 12px;
                    color: #666;
                }
                @media print {
                    body { margin: 0; }
                    .no-print { display: none; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="company-name">Sistema de Controle Financeiro</div>
                <div class="report-info">
                    Relatório ${type} - Ano ${year}<br>
                    Gerado em: ${date}
                </div>
            </div>
            
            <div class="summary-box">
                <h3>Resumo do Relatório</h3>
                ${document.getElementById('report-summary').innerHTML}
            </div>
            
            <div>
                <h3>Detalhamento</h3>
                <table>
                    <thead>
                        ${document.getElementById('report-table-header').innerHTML}
                    </thead>
                    <tbody>
                        ${document.querySelector('#report-table tbody').innerHTML}
                    </tbody>
                </table>
            </div>
            
            <div class="footer">
                Este relatório foi gerado automaticamente pelo Sistema de Controle Financeiro<br>
                Data de impressão: ${new Date().toLocaleString('pt-BR')}
            </div>
        </body>
        </html>
    `;
    
    // Escreve o conteúdo na nova janela e imprime
    printWindow.document.write(printHTML);
    printWindow.document.close();
    
    // Aguarda o carregamento e inicia a impressão
    printWindow.onload = function() {
        setTimeout(() => {
            printWindow.print();
            printWindow.close();
        }, 500);
    };
}
</script>
