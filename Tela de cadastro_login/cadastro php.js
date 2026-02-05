// ========== UTILITÁRIOS ==========

// Formatar CPF
function formatarCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d)/, '$1.$2');
    cpf = cpf.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    return cpf;
}

// Formatar Telefone
function formatarTelefone(telefone) {
    telefone = telefone.replace(/\D/g, '');
    if (telefone.length <= 10) {
        telefone = telefone.replace(/(\d{2})(\d)/, '($1) $2');
        telefone = telefone.replace(/(\d{4})(\d)/, '$1-$2');
    } else {
        telefone = telefone.replace(/(\d{2})(\d)/, '($1) $2');
        telefone = telefone.replace(/(\d{5})(\d)/, '$1-$2');
    }
    return telefone;
}

// Validar CPF
function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if (cpf.length !== 11) return false;
    if (/^(\d)\1+$/.test(cpf)) return false;
    
    let soma = 0;
    let resto;
    
    for (let i = 1; i <= 9; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (11 - i);
    }
    
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.substring(9, 10))) return false;
    
    soma = 0;
    for (let i = 1; i <= 10; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (12 - i);
    }
    
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.substring(10, 11))) return false;
    
    return true;
}

// Validar Email
function validarEmail(email) {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
}

// Mostrar mensagem
function mostrarMensagem(mensagem, tipo = 'erro') {
    const container = document.getElementById('mensagem-container');
    
    const msgDiv = document.createElement('div');
    msgDiv.className = `mensagem ${tipo}`;
    msgDiv.textContent = mensagem;
    
    container.innerHTML = '';
    container.appendChild(msgDiv);
    
    // Auto-remover após 5 segundos
    setTimeout(() => {
        msgDiv.remove();
    }, 5000);
    
    // Scroll suave para a mensagem
    msgDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// ========== FORMATAÇÃO AUTOMÁTICA DOS INPUTS ==========
document.addEventListener('DOMContentLoaded', function() {
    
    // Formatar CPF
    const cpfInput = document.getElementById('cpf');
    if (cpfInput) {
        cpfInput.addEventListener('input', function(e) {
            e.target.value = formatarCPF(e.target.value);
        });
    }
    
    // Formatar Telefone
    const telefoneInput = document.getElementById('telefone');
    if (telefoneInput) {
        telefoneInput.addEventListener('input', function(e) {
            e.target.value = formatarTelefone(e.target.value);
        });
    }
});

// ========== CADASTRO COM PHP ==========
const formCadastro = document.getElementById('formCadastro');

if (formCadastro) {
    formCadastro.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const nome = document.getElementById('nome').value.trim();
        const cpf = document.getElementById('cpf').value.trim();
        const telefone = document.getElementById('telefone').value.trim();
        const email = document.getElementById('email').value.trim();
        const senha = document.getElementById('senha').value;
        const confirmarSenha = document.getElementById('confirmar_senha').value;
        
        // Validações no front-end
        if (!nome || !cpf || !telefone || !email || !senha || !confirmarSenha) {
            mostrarMensagem('⚠️ Por favor, preencha todos os campos!');
            return;
        }
        
        if (!validarEmail(email)) {
            mostrarMensagem('⚠️ Por favor, insira um email válido!');
            return;
        }
        
        if (!validarCPF(cpf)) {
            mostrarMensagem('⚠️ CPF inválido! Verifique e tente novamente.');
            return;
        }
        
        if (senha.length < 6) {
            mostrarMensagem('⚠️ A senha deve ter no mínimo 6 caracteres!');
            return;
        }
        
        if (senha !== confirmarSenha) {
            mostrarMensagem('⚠️ As senhas não coincidem!');
            return;
        }
        
        // Desabilitar botão durante o envio
        const botao = formCadastro.querySelector('button[type="submit"]');
        const textoOriginal = botao.textContent;
        botao.disabled = true;
        botao.textContent = 'Cadastrando...';
        
        try {
            // Criar FormData
            const formData = new FormData();
            formData.append('nome', nome);
            formData.append('cpf', cpf);
            formData.append('telefone', telefone);
            formData.append('email', email);
            formData.append('senha', senha);
            formData.append('confirmar_senha', confirmarSenha);
            
            // Enviar requisição AJAX
            const response = await fetch('cadastrar.php', {
                method: 'POST',
                body: formData
            });
            
            const resultado = await response.json();
            
            if (resultado.sucesso) {
                mostrarMensagem(`✅ ${resultado.mensagem}`, 'sucesso');
                
                // Limpar formulário
                formCadastro.reset();
                
                // Redirecionar após 2 segundos
                setTimeout(() => {
                    window.location.href = resultado.redirect || 'dashboard.php';
                }, 2000);
                
            } else {
                mostrarMensagem(`❌ ${resultado.mensagem}`);
                botao.disabled = false;
                botao.textContent = textoOriginal;
            }
            
        } catch (error) {
            console.error('Erro na requisição:', error);
            mostrarMensagem('❌ Erro ao processar cadastro. Tente novamente.');
            botao.disabled = false;
            botao.textContent = textoOriginal;
        }
    });
}