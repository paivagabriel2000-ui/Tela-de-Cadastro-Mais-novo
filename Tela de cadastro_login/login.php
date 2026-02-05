<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

include("conexao.php");

// ============================================
// FUNÇÃO PARA LIMPAR DADOS
// ============================================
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
// RECEBER E VALIDAR DADOS
// ============================================
$email = isset($_POST['email']) ? limparDados($_POST['email']) : '';
$senha = isset($_POST['senha']) ? $_POST['senha'] : '';

// Validações básicas
$erros = [];

if (empty($email)) {
    $erros[] = 'Email é obrigatório';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'Email inválido';
}

if (empty($senha)) {
    $erros[] = 'Senha é obrigatória';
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
// BUSCAR USUÁRIO NO BANCO
// ============================================
$sql = "SELECT id, cpf, nome, email, telefone, senha, ativo FROM cliente WHERE email = ? LIMIT 1";
$stmt = mysqli_prepare($conexao, $sql);

if (!$stmt) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Erro ao processar login. Tente novamente.'
    ]);
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

// ============================================
// VERIFICAR SE USUÁRIO EXISTE
// ============================================
if (mysqli_num_rows($resultado) === 0) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Email ou senha incorretos'
    ]);
    mysqli_stmt_close($stmt);
    exit;
}

$usuario = mysqli_fetch_assoc($resultado);
mysqli_stmt_close($stmt);

// ============================================
// VERIFICAR SE USUÁRIO ESTÁ ATIVO
// ============================================
if (!$usuario['ativo']) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Usuário inativo. Entre em contato com o suporte.'
    ]);
    exit;
}

// ============================================
// VERIFICAR SENHA
// ============================================
if (!password_verify($senha, $usuario['senha'])) {
    echo json_encode([
        'sucesso' => false,
        'mensagem' => 'Email ou senha incorretos'
    ]);
    exit;
}

// ============================================
// ATUALIZAR ÚLTIMO ACESSO
// ============================================
$sql_update = "UPDATE cliente SET ultimo_acesso = CURRENT_TIMESTAMP WHERE id = ?";
$stmt_update = mysqli_prepare($conexao, $sql_update);
if ($stmt_update) {
    mysqli_stmt_bind_param($stmt_update, "i", $usuario['id']);
    mysqli_stmt_execute($stmt_update);
    mysqli_stmt_close($stmt_update);
}

// ============================================
// CRIAR SESSÃO
// ============================================
// Regenerar ID da sessão por segurança
session_regenerate_id(true);

$_SESSION['cliente_id'] = $usuario['id'];
$_SESSION['nome'] = $usuario['nome'];
$_SESSION['email'] = $usuario['email'];
$_SESSION['cpf'] = $usuario['cpf'];
$_SESSION['telefone'] = $usuario['telefone'];
$_SESSION['logado'] = true;
$_SESSION['login_time'] = time();

// ============================================
// LOGIN BEM-SUCEDIDO
// ============================================
echo json_encode([
    'sucesso' => true,
    'mensagem' => 'Login realizado com sucesso!',
    'usuario' => [
        'nome' => $usuario['nome'],
        'email' => $usuario['email']
    ],
    'redirect' => 'dashboard.php'
]);
?>