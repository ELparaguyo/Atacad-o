<?php
session_start();

require_once 'config/conexao.php';

if (!isset($_SESSION['usuario_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['carrinho'])) {
    header('Location: carrinho.php');
    exit;
}

$pagamento = $_POST['pagamento'] ?? '';

if (!in_array($pagamento, ['PIX', 'Boleto', 'Cartão'], true)) {
    die("Forma de pagamento inválida.");
}

try {
    $pdo->beginTransaction();

    $total = 0;
    $itens = [];

    foreach ($_SESSION['carrinho'] as $id => $produto) {
        $consulta = $pdo->prepare(
            "SELECT id, preco, estoque FROM produtos WHERE id = ? FOR UPDATE"
        );

        $consulta->execute([(int) $id]);
        $dados = $consulta->fetch(PDO::FETCH_ASSOC);

        $quantidade = (int) $produto['quantidade'];

        if (!$dados || $quantidade < 1 || $dados['estoque'] < $quantidade) {
            throw new Exception("Produto sem estoque suficiente.");
        }

        $subtotal = $dados['preco'] * $quantidade;
        $total += $subtotal;

        $itens[] = [
            'id' => $dados['id'],
            'preco' => $dados['preco'],
            'quantidade' => $quantidade
        ];
    }

    $consulta = $pdo->prepare(
        "INSERT INTO pedidos (usuario_id, total, pagamento)
         VALUES (?, ?, ?)"
    );

    $consulta->execute([
        $_SESSION['usuario_id'],
        $total,
        $pagamento
    ]);

    $pedidoId = $pdo->lastInsertId();

    foreach ($itens as $item) {
        $consulta = $pdo->prepare(
            "INSERT INTO itens_pedido
             (pedido_id, produto_id, quantidade, preco)
             VALUES (?, ?, ?, ?)"
        );

        $consulta->execute([
            $pedidoId,
            $item['id'],
            $item['quantidade'],
            $item['preco']
        ]);

        $consulta = $pdo->prepare(
            "UPDATE produtos
             SET estoque = estoque - ?
             WHERE id = ? AND estoque >= ?"
        );

        $consulta->execute([
            $item['quantidade'],
            $item['id'],
            $item['quantidade']
        ]);

        if ($consulta->rowCount() !== 1) {
            throw new Exception("Não foi possível atualizar o estoque.");
        }
    }

    $pdo->commit();

    unset($_SESSION['carrinho']);

    $sucesso = true;

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    $sucesso = false;
    $erro = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação da Compra - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">ATACADÃO</a>
    </div>
</nav>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body text-center p-5">

                    <?php if ($sucesso): ?>

                        <div class="text-success mb-3">
                            <h1>✓</h1>
                        </div>

                        <h2 class="text-success fw-bold">
                            Compra realizada com sucesso!
                        </h2>

                        <p class="text-muted mt-3">
                            Seu pedido foi registrado.
                        </p>

                        <hr>

                        <p>
                            <strong>Número do pedido:</strong>
                            <?= htmlspecialchars((string) $pedidoId) ?>
                        </p>

                        <p>
                            <strong>Total:</strong>
                            R$ <?= number_format($total, 2, ',', '.') ?>
                        </p>

                        <p>
                            <strong>Pagamento:</strong>
                            <?= htmlspecialchars($pagamento) ?>
                        </p>

                        <a href="index.php" class="btn btn-primary mt-3">
                            Voltar para a loja
                        </a>

                    <?php else: ?>

                        <h2 class="text-danger fw-bold">
                            Não foi possível concluir a compra
                        </h2>

                        <div class="alert alert-danger mt-3">
                            <?= htmlspecialchars($erro) ?>
                        </div>

                        <a href="carrinho.php" class="btn btn-primary mt-3">
                            Voltar ao carrinho
                        </a>

                    <?php endif; ?>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>