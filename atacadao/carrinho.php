<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrinho - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container py-5">

        <h1 class="mb-4">🛒 Meu Carrinho</h1>

        <?php if (empty($_SESSION['carrinho'])): ?>

            <div class="alert alert-info">
                Seu carrinho está vazio.
            </div>

            <a href="index.php" class="btn btn-primary">
                Voltar para a loja
            </a>

        <?php else: ?>

            <div class="row g-4">

                <div class="col-md-8">

                    <?php foreach ($_SESSION['carrinho'] as $indice => $produto): ?>

                        <?php
                        $quantidade = $produto['quantidade'] ?? 1;
                        $subtotal = $produto['preco'] * $quantidade;
                        $total += $subtotal;
                        ?>

                        <div class="card shadow-sm mb-3">

                            <div class="card-body">

                                <h5 class="card-title">
                                    <?= htmlspecialchars($produto['nome']) ?>
                                </h5>

                                <p class="mb-1">
                                    Preço: R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                </p>

                                <p class="mb-2">
                                    Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?>
                                </p>

                                <div class="d-flex align-items-center gap-3 flex-wrap">

                                    <span>Quantidade: <?= $quantidade ?></span>

                                    <form action="atualizar_quantidade.php" method="POST" class="d-flex gap-2">

                                        <input type="hidden" name="indice" value="<?= $indice ?>">

                                        <button type="submit" name="acao" value="diminuir"
                                            class="btn btn-outline-secondary btn-sm">
                                            −
                                        </button>

                                        <button type="submit" name="acao" value="aumentar"
                                            class="btn btn-outline-primary btn-sm">
                                            +
                                        </button>

                                    </form>

                                    <form action="remover.php" method="POST">

                                        <input type="hidden" name="indice" value="<?= $indice ?>">

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Remover
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="col-md-4">

                    <div class="card shadow-sm">

                        <div class="card-body">

                            <h4>Resumo da compra</h4>

                            <hr>

                            <h3 class="text-primary">
                                R$ <?= number_format($total, 2, ',', '.') ?>
                            </h3>

                            <a href="finalizar.php" class="btn btn-success w-100 mt-3">
                                Finalizar compra
                            </a>

                            <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">
                                Voltar para a loja
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        <?php endif; ?>

    </div>

</body>
</html>