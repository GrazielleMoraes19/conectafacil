// ===== MODAL =====
function abrirModal(id) {
    document.getElementById(id).classList.add('active');
}

function fecharModal(id) {
    document.getElementById(id).classList.remove('active');
}

// Fechar modal ao clicar fora
document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
        if (e.target === this) {
            this.classList.remove('active');
        }
    });
});

// ===== CONFIRMAÇÃO =====
function confirmar(msg) {
    return confirm(msg);
}

// ===== CÁLCULO AUTOMÁTICO DE DIAS =====
function calcularDias() {
    const retirada = document.getElementById('data_retirada');
    const devolucao = document.getElementById('data_devolucao_prevista');
    const totalDiv = document.getElementById('total_dias');
    const valorDiv = document.getElementById('valor_total');

    if (retirada && devolucao && retirada.value && devolucao.value) {
        const d1 = new Date(retirada.value);
        const d2 = new Date(devolucao.value);
        const diff = Math.ceil((d2 - d1) / (1000 * 60 * 60 * 24));

        if (diff <= 0) {
            if (totalDiv) totalDiv.textContent = 'Data inválida';
            return;
        }

        if (totalDiv) totalDiv.textContent = diff + ' dia(s)';

        const valorDiaria = parseFloat(retirada.getAttribute('data-valor') || 0);
        const total = diff * valorDiaria;
        if (valorDiv) {
            valorDiv.textContent = 'R$ ' + total.toFixed(2).replace('.', ',');
        }
    }
}

// ===== FILTRO DE TABELA =====
function filtrarTabela(inputId, tabelaId) {
    const input = document.getElementById(inputId);
    const tabela = document.getElementById(tabelaId);
    const filtro = input.value.toLowerCase();
    const linhas = tabela.querySelectorAll('tbody tr');

    linhas.forEach(linha => {
        const texto = linha.textContent.toLowerCase();
        linha.style.display = texto.includes(filtro) ? '' : 'none';
    });
}

// ===== DATA ATUAL NO INPUT =====
function setDataHoje(inputId) {
    const input = document.getElementById(inputId);
    if (input) {
        const hoje = new Date().toISOString().split('T')[0];
        input.value = hoje;
    }
}

// ===== ALERTA AUTO-CLOSE =====
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 5000);
});

// ===== TOGGLE SIDEBAR (MOBILE) =====
function toggleSidebar() {
    document.querySelector('.sidebar').classList.toggle('open');
}