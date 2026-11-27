<?php
session_start();

if (
    !isset($_SESSION['usuario_id']) ||
    ($_SESSION['usuario_tipo'] ?? '') !== 'admin'
) {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ATACADÃO | ADMIN</span>

            <a href="../logout.php" class="btn btn-outline-light">
                Sair da conta
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <div class="mb-4">
            <h1 class="fw-bold">Painel Administrativo</h1>

            <h5 class="text-muted">
                Bem-vindo, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!
            </h5>

            <p>Gerencie os produtos e acompanhe os pedidos da loja.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="card-title">📦 Gerenciar Produtos</h3>

                        <p class="text-muted">
                            Adicione, edite e exclua produtos da loja.
                        </p>

                        <a href="produtos.php" class="btn btn-primary">
                            Acessar produtos
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body p-4">
                        <h3 class="card-title">🛒 Visualizar Pedidos</h3>

                        <p class="text-muted">
                            Consulte os pedidos realizados pelos clientes.
                        </p>

                        <a href="pedidos.php" class="btn btn-success">
                            Acessar pedidos
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <div class="mt-4">
            <a href="../index.php" class="btn btn-outline-secondary">
                Voltar para a loja
            </a>
        </div>

    </main>

</body>
</html>