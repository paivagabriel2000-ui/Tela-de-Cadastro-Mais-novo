<?php
session_start();

// ============================================
// VERIFICAR SE O USUÁRIO ESTÁ LOGADO
// ============================================
if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
    header('Location: login-php.html');
    exit;
}

// Obter dados da sessão
$nome = isset($_SESSION['nome']) ? htmlspecialchars($_SESSION['nome']) : 'Usuário';
$email = isset($_SESSION['email']) ? htmlspecialchars($_SESSION['email']) : '';
$cpf = isset($_SESSION['cpf']) ? $_SESSION['cpf'] : '';
$telefone = isset($_SESSION['telefone']) ? $_SESSION['telefone'] : '';

// Formatar CPF para exibição
function formatarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    if (strlen($cpf) === 11) {
        return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
    }
    return $cpf;
}

// Formatar telefone para exibição
function formatarTelefone($telefone) {
    $telefone = preg_replace('/[^0-9]/', '', $telefone);
    if (strlen($telefone) === 11) {
        return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 5) . '-' . substr($telefone, 7, 4);
    } elseif (strlen($telefone) === 10) {
        return '(' . substr($telefone, 0, 2) . ') ' . substr($telefone, 2, 4) . '-' . substr($telefone, 6, 4);
    }
    return $telefone;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - sistema_de_vendas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #7a3002 0%, #9a4002 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            padding: 20px 40px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .navbar h1 {
            color: #7a3002;
            font-size: 24px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .user-info span {
            color: #333;
            font-weight: 500;
        }
        
        .btn-logout {
            background: #7a3002;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover {
            background: #9a4002;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(122, 48, 2, 0.4);
        }
        
        .container {
            flex: 1;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
        }
        
        .welcome-card {
            background: white;
            border-radius: 12px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-bottom: 30px;
        }
        
        .welcome-card h2 {
            color: #7a3002;
            font-size: 32px;
            margin-bottom: 10px;
        }
        
        .welcome-card p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 10px;
        }
        
        .user-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-top: 20px;
        }
        
        .user-details h3 {
            color: #7a3002;
            margin-bottom: 15px;
        }
        
        .user-detail-item {
            display: flex;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .user-detail-item:last-child {
            border-bottom: none;
        }
        
        .user-detail-label {
            font-weight: 600;
            color: #495057;
            width: 120px;
        }
        
        .user-detail-value {
            color: #6c757d;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        
        .info-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }
        
        .info-card:hover {
            transform: translateY(-5px);
        }
        
        .info-card h3 {
            color: #7a3002;
            font-size: 20px;
            margin-bottom: 15px;
        }
        
        .info-card p {
            color: #666;
            line-height: 1.5;
        }
        
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 15px;
                padding: 20px;
            }
            
            .container {
                padding: 20px;
            }
            
            .welcome-card {
                padding: 25px;
            }
            
            .user-detail-item {
                flex-direction: column;
            }
            
            .user-detail-label {
                width: 100%;
                margin-bottom: 5px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>🌾 Sistema Fazenda</h1>
        <div class="user-info">
            <span>Olá, <strong><?php echo $nome; ?></strong></span>
            <button class="btn-logout" onclick="logout()">Sair</button>
        </div>
    </nav>
    
    <div class="container">
        <div class="welcome-card">
            <h2>Bem-vindo ao Dashboard! 🎉</h2>
            <p>Você está logado no sistema.</p>
            
            <div class="user-details">
                <h3>Suas Informações</h3>
                <div class="user-detail-item">
                    <span class="user-detail-label">Nome:</span>
                    <span class="user-detail-value"><?php echo $nome; ?></span>
                </div>
                <div class="user-detail-item">
                    <span class="user-detail-label">Email:</span>
                    <span class="user-detail-value"><?php echo $email; ?></span>
                </div>
                <div class="user-detail-item">
                    <span class="user-detail-label">CPF:</span>
                    <span class="user-detail-value"><?php echo formatarCPF($cpf); ?></span>
                </div>
                <div class="user-detail-item">
                    <span class="user-detail-label">Telefone:</span>
                    <span class="user-detail-value"><?php echo formatarTelefone($telefone); ?></span>
                </div>
            </div>
        </div>
        
        <div class="info-grid">
            <div class="info-card">
                <h3>📊 Estatísticas</h3>
                <p>Visualize dados e métricas do sistema.</p>
            </div>
            
            <div class="info-card">
                <h3>👤 Perfil</h3>
                <p>Gerencie suas informações pessoais.</p>
            </div>
            
            <div class="info-card">
                <h3>⚙️ Configurações</h3>
                <p>Ajuste as preferências do sistema.</p>
            </div>
            
            <div class="info-card">
                <h3>📝 Relatórios</h3>
                <p>Gere e visualize relatórios detalhados.</p>
            </div>
        </div>
    </div>
    
    <script>
        function logout() {
            if (confirm('Deseja realmente sair?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>
</body>
</html>