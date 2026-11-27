<?php
session_start();

require_once 'config/conexao.php';

$id = (int) ($_GET['id'] ?? 0);

$consulta = $pdo->prepare(
    "SELECT * FROM produtos WHERE id = ?"
);

$consulta->execute([$id]);

$produto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($produto['nome']) ?> - Atacadão</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container py-5">
        <div class="card shadow-sm mx-auto" style="max-width: 650px;">
            <div class="card-body p-4">

                <h1 class="mb-3"><?= htmlspecialchars($produto['nome']) ?></h1>

                <p class="text-muted">
                    <?= htmlspecialchars($produto['descricao']) ?>
                </p>

                <h2 class="text-primary my-4">
                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                </h2>

                <p>
                    <strong>Estoque disponível:</strong>
                    <?= $produto['estoque'] ?>
                </p>

                <form action="adicionar.php" method="POST">
                    <input type="hidden" name="id" value="<?= $produto['id'] ?>">

                    <button type="submit" class="btn btn-success w-100">
                        Adicionar ao carrinho
                    </button>
                </form>

                <a href="index.php" class="btn btn-outline-secondary w-100 mt-2">
                    Voltar para a loja
                </a>

            </div>
        </div>
    </div>

</body>
</html>