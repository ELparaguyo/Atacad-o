<?php
session_start();

require_once '../config/conexao.php';

if (
    !isset($_SESSION['usuario_id']) ||
    ($_SESSION['usuario_tipo'] ?? '') !== 'admin'
) {
    header('Location: ../index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) ($_POST['id'] ?? 0);

    if ($id > 0) {

        $consulta = $pdo->prepare(
            "DELETE FROM produtos WHERE id = ?"
        );

        try {
            $consulta->execute([$id]);
        } catch (PDOException $e) {
            die("Não foi possível excluir. Esse produto pode estar vinculado a um pedido.");
        }
    }
}

header('Location: produtos.php');
exit;