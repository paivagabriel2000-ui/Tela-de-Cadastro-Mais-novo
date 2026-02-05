<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

include("conexao.php");

// ============================================
// FUNÇÕES DE VALIDAÇÃO
// ============================================

// Validar CPF
function validarCPF($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpf) != 11) {
        return false;
    }
    
    // Verificar se todos os dígitos são iguais
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }
    
    // Validar dígitos verificadores
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}

// Validar email
function validarEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Limpar dados
function limparDados($dados) {
    global $conexao;
    $dados = trim($dados);
    $dados = stripslashes($dados);
    $dados = htmlspecialchars($dados, ENT_QUOTES, 'UTF-8');
    return mysqli_real_escape_string($conexao, $dados);
}

// ============================================
// VERIFICAR SE É UMA REQUISIÇÃO POST
// ============================================
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Método não permitido'
    ]);
    exit;
}

// ============================================
// RECEBER E LIMPAR DADOS
// ============================================
$cpf = isset($_POST['cpf']) ? limparDados($_POST['cpf']) : '';
$nome = isset($_POST['nome']) ? limparDados($_POST['nome']) : '';
$email = isset($_POST['email']) ? limparDados($_POST['email']) : '';
$telefone = isset($_POST['telefone']) ? limparDados($_POST['telefone']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';
$confirmar_senha = isset($_POST['confirmar_senha']) ? $_POST['confirmar_senha'] : '';

// ============================================
// VALIDAÇÕES
// ============================================
$erros = [];

if (empty($nome)) {
    $erros[] = 'Nome é obrigatório';
} elseif (strlen($nome) < 3) {
    $erros[] = 'Nome deve ter no mínimo 3 caracteres';
} elseif (strlen($nome) > 255) {
    $erros[] = 'Nome deve ter no máximo 255 caracteres';
}

if (empty($cpf)) {
    $erros[] = 'CPF é obrigatório';
} elseif (!validarCPF($cpf)) {
    $erros[] = 'CPF inválido';
}

if (empty($email)) {
    $erros[] = 'Email é obrigatório';
} elseif (!validarEmail($email)) {
    $erros[] = 'Email inválido';
}

if (empty($telefone)) {
    $erros[] = 'Telefone é obrigatório';
}

if (empty($senha)) {
    $erros[] = 'Senha é obrigatória';
} elseif (strlen($senha) < 6) {
    $erros[] = 'Senha deve ter no mínimo 6 caracteres';
} elseif (strlen($senha) > 100) {
    $erros[] = 'Senha deve ter no máximo 100 caracteres';
}

if ($senha !== $confirmar_senha) {
    $erros[] = 'As senhas não coincidem';
}

// Se houver erros, retornar
if (!empty($erros)) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => implode(', ', $erros)
    ]);
    exit;
}

// ============================================
// REMOVER FORMATAÇÃO DO CPF E TELEFONE
// ============================================
$cpf_limpo = preg_replace('/[^0-9]/', '', $cpf);
$telefone_limpo = preg_replace('/[^0-9]/', '', $telefone);

// ============================================
// VERIFICAR SE CPF JÁ EXISTE
// ============================================
$sql_verifica_cpf = "SELECT id FROM cliente WHERE cpf = ? LIMIT 1";
$stmt_cpf = mysqli_prepare($conexao, $sql_verifica_cpf);

if (!$stmt_cpf) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao processar cadastro. Tente novamente.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt_cpf, "s", $cpf_limpo);
mysqli_stmt_execute($stmt_cpf);
$resultado_cpf = mysqli_stmt_get_result($stmt_cpf);

if (mysqli_num_rows($resultado_cpf) > 0) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'CPF já cadastrado'
    ]);
    mysqli_stmt_close($stmt_cpf);
    exit;
}
mysqli_stmt_close($stmt_cpf);

// ============================================
// VERIFICAR SE EMAIL JÁ EXISTE
// ============================================
$sql_verifica_email = "SELECT id FROM cliente WHERE email = ? LIMIT 1";
$stmt_email = mysqli_prepare($conexao, $sql_verifica_email);

if (!$stmt_email) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao processar cadastro. Tente novamente.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt_email, "s", $email);
mysqli_stmt_execute($stmt_email);
$resultado_email = mysqli_stmt_get_result($stmt_email);

if (mysqli_num_rows($resultado_email) > 0) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Email já cadastrado'
    ]);
    mysqli_stmt_close($stmt_email);
    exit;
}
mysqli_stmt_close($stmt_email);

// ============================================
// HASH DA SENHA
// ============================================
$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

// ============================================
// INSERIR NO BANCO DE DADOS
// ============================================
$sql = "INSERT INTO cliente (cpf, nome, email, telefone, senha, ativo, data_cadastro) 
        VALUES (?, ?, ?, ?, ?, 1, CURRENT_TIMESTAMP)";

$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao processar cadastro. Tente novamente.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "sssss", $cpf_limpo, $nome, $email, $telefone_limpo, $senha_hash);

if (mysqli_stmt_execute($stmt)) {
    $cliente_id = mysqli_insert_id($conexao);
    
    // ============================================
    // CRIAR SESSÃO AUTOMÁTICA
    // ============================================
    session_regenerate_id(true);
    
    $_SESSION['cliente_id'] = $cliente_id;
    $_SESSION['nome'] = $nome;
    $_SESSION['email'] = $email;
    $_SESSION['cpf'] = $cpf_limpo;
    $_SESSION['telefone'] = $telefone_limpo;
    $_SESSION['logado'] = true;
    $_SESSION['login_time'] = time();
    
    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Cadastro realizado com sucesso!',
        'redirect' => 'dashboard.php'
    ]);
} else {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao realizar cadastro. Tente novamente.'
    ]);
}

mysqli_stmt_close($stmt);
?>