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

$total = 0;

foreach ($_SESSION['carrinho'] as $produto) {
    $total += $produto['preco'] * $produto['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Finalizar compra - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4">Finalizar compra</h1>

        <div class="row g-4">

            <div class="col-md-7">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h4 class="mb-3">Resumo do pedido</h4>

                        <?php foreach ($_SESSION['carrinho'] as $produto): ?>

                            <div class="d-flex justify-content-between border-bottom py-3">
                                <div>
                                    <strong><?= htmlspecialchars($produto['nome']) ?></strong>
                                    <p class="text-muted mb-0">
                                        Quantidade: <?= $produto['quantidade'] ?>
                                    </p>
                                </div>

                                <span>
                                    R$ <?= number_format($produto['preco'] * $produto['quantidade'], 2, ',', '.') ?>
                                </span>
                            </div>

                        <?php endforeach; ?>

                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm">
                    <div class="card-body">

                        <h4>Pagamento</h4>
                        <hr>

                        <p class="text-muted">Total da compra:</p>

                        <h2 class="text-primary mb-4">
                            R$ <?= number_format($total, 2, ',', '.') ?>
                        </h2>

                        <form action="processar_pedido.php" method="POST">

                            <label class="form-label">Forma de pagamento:</label>

                            <select name="pagamento" class="form-select mb-3" required>
                                <option value="">Escolha uma opção</option>
                                <option value="PIX">PIX</option>
                                <option value="Boleto">Boleto</option>
                                <option value="Cartão">Cartão</option>
                            </select>

                            <button type="submit" class="btn btn-success w-100">
                                Confirmar compra
                            </button>

                        </form>

                        <a href="carrinho.php" class="btn btn-outline-secondary w-100 mt-2">
                            Voltar ao carrinho
                        </a>

                    </div>
                </div>
            </div>

        </div>

    </div>

</body>
</html>