<?php
session_start();

require_once 'config/conexao.php';

if (isset($_POST['indice'], $_POST['acao'])) {

    $indice = (int) $_POST['indice'];
    $acao = $_POST['acao'];

    if (isset($_SESSION['carrinho'][$indice])) {

        if ($acao === 'aumentar') {

            $consulta = $pdo->prepare(
                "SELECT estoque FROM produtos WHERE id = ?"
            );

            $consulta->execute([$indice]);
            $estoque = $consulta->fetchColumn();

            if (
                $estoque !== false &&
                $_SESSION['carrinho'][$indice]['quantidade'] < $estoque
            ) {
                $_SESSION['carrinho'][$indice]['quantidade']++;
            }

        } elseif ($acao === 'diminuir') {

            if ($_SESSION['carrinho'][$indice]['quantidade'] > 1) {
                $_SESSION['carrinho'][$indice]['quantidade']--;
            }
        }
    }
}

header('Location: carrinho.php');
exit;