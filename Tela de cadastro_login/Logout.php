<?php
/**
 * Logout - Encerrar sessão do usuário
 */

session_start();

// ============================================
// DESTRUIR TODAS AS VARIÁVEIS DE SESSÃO
// ============================================
$_SESSION = array();

// ============================================
// DESTRUIR O COOKIE DE SESSÃO SE EXISTIR
// ============================================
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 42000, '/');
}

// ============================================
// DESTRUIR A SESSÃO
// ============================================
session_destroy();

// ============================================
// REDIRECIONAR PARA A PÁGINA DE LOGIN
// ============================================
header('Location: login-php.html');
exit;
?>