<?php
/**
 * Disciplian: Desenvolvimento Web II (DWII)
 * Arquivo: logout.php (raiz)
 * Descrição: Encerra a sessão e devolve o usuário à home.
 */
    require_once __DIR__ . '/includes/auth.php';
    $_SESSION= [];
    IF (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(
            session_name(), '', time() - 42000,
            $p['path'], $p['domain'], $p['secure'], $p['httponly']
        );
    }
    session_destroy();

    header('Location: login.php');
    exit;
?>