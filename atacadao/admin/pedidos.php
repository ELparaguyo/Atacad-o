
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

$consulta = $pdo->query("
    SELECT pedidos.*, usuarios.nome AS cliente, usuarios.email
    FROM pedidos
    INNER JOIN usuarios ON pedidos.usuario_id = usuarios.id
    ORDER BY pedidos.data_pedido DESC
");

$pedidos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ATACADÃO | ADMIN</span>

            <a href="index.php" class="btn btn-outline-light">
                Voltar ao painel
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <h1 class="fw-bold mb-2">Pedidos dos Clientes</h1>
        <p class="text-muted mb-4">Acompanhe as compras realizadas na loja.</p>

        <?php if (empty($pedidos)): ?>

            <div class="alert alert-info">
                Nenhum pedido realizado ainda.
            </div>

        <?php else: ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">

                            <thead class="table-primary">
                                <tr>
                                    <th>Número</th>
                                    <th>Cliente</th>
                                    <th>E-mail</th>
                                    <th>Total</th>
                                    <th>Pagamento</th>
                                    <th>Status</th>
                                    <th>Data</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($pedidos as $pedido): ?>

                                    <tr>
                                        <td>#<?= $pedido['id'] ?></td>

                                        <td>
                                            <?= htmlspecialchars($pedido['cliente']) ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($pedido['email']) ?>
                                        </td>

                                        <td class="fw-bold">
                                            R$ <?= number_format($pedido['total'], 2, ',', '.') ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($pedido['pagamento']) ?>
                                        </td>

                                        <td>
                                            <span class="badge text-bg-info">
                                                <?= htmlspecialchars($pedido['status']) ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= date('d/m/Y H:i', strtotime($pedido['data_pedido'])) ?>
                                        </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>
                    </div>

                </div>
            </div>

        <?php endif; ?>

    </main>

</body>
</html>
