// ========== UTILITÁRIOS ==========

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

// ========== LOGIN COM PHP ==========
document.addEventListener('DOMContentLoaded', function() {
    const formLogin = document.getElementById('formLogin');
    
    if (formLogin) {
        formLogin.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value.trim();
            const senha = document.getElementById('senha').value;
            
            // Validações no front-end
            if (!email || !senha) {
                mostrarMensagem('⚠️ Por favor, preencha todos os campos!');
                return;
            }
            
            // Validar formato do email
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                mostrarMensagem('⚠️ Por favor, insira um email válido!');
                return;
            }
            
            // Desabilitar botão durante o envio
            const botao = formLogin.querySelector('button[type="submit"]');
            const textoOriginal = botao.textContent;
            botao.disabled = true;
            botao.textContent = 'Entrando...';
            
            try {
                // Criar FormData
                const formData = new FormData();
                formData.append('email', email);
                formData.append('senha', senha);
                
                // Enviar requisição AJAX
                const response = await fetch('login.php', {
                    method: 'POST',
                    body: formData
                });
                
                const resultado = await response.json();
                
                if (resultado.sucesso) {
                    mostrarMensagem(`✅ ${resultado.mensagem}`, 'sucesso');
                    
                    // Limpar formulário
                    formLogin.reset();
                    
                    // Redirecionar após 1 segundo
                    setTimeout(() => {
                        window.location.href = resultado.redirect || 'dashboard.php';
                    }, 1000);
                    
                } else {
                    mostrarMensagem(`❌ ${resultado.mensagem}`);
                    botao.disabled = false;
                    botao.textContent = textoOriginal;
                }
                
            } catch (error) {
                console.error('Erro na requisição:', error);
                mostrarMensagem('❌ Erro ao processar login. Verifique sua conexão.');
                botao.disabled = false;
                botao.textContent = textoOriginal;
            }
        });
    }
});

// ========== FUNÇÃO DO BOTÃO VOLTAR ==========
const btnVoltar = document.getElementById('btn-voltar');
if (btnVoltar) {
    btnVoltar.addEventListener('click', function() {
        window.location.href = 'index.html';
    });
}