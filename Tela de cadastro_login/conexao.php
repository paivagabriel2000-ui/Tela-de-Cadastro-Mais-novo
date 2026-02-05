<?php
header('Content-Type: application/json; charset=utf-8');

// Configurações do banco de dados
$servidor = "sql110.infinityfree.com";
$usuario  = "if0_41025039";
$senha    = "keRD5cYNKl";
$banco    = "if0_41025039_sistema_de_vendas";

// Criar conexão
$conexao = mysqli_connect($servidor, $usuario, $senha, $banco);

// Verificar conexão

if (!$conexao) {
    die("Erro na conexão: " . mysqli_connect_error());
  
}
echo "Conectado com sucesso!";
?>