<?php
session_start();

if (isset($_POST['indice'])) {

    $indice = (int) $_POST['indice'];

    if (isset($_SESSION['carrinho'][$indice])) {
        unset($_SESSION['carrinho'][$indice]);
    }
}

header('Location: carrinho.php');
exit;