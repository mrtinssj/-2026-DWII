<?php
$destino = '../02_projetoPHP-02_refatorado/catalogo.php';

if (!empty($_SERVER['QUERY_STRING'])) {
    $destino .= '?' . $_SERVER['QUERY_STRING'];
}

header('Location: ' . $destino);
exit;
