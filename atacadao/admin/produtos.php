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
    SELECT produtos.*, categorias.nome AS categoria
    FROM produtos
    LEFT JOIN categorias
    ON produtos.categoria_id = categorias.id
");

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos - Atacadão</title>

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

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
            <div>
                <h1 class="fw-bold">Gerenciar Produtos</h1>
                <p class="text-muted mb-0">Consulte e gerencie os produtos da loja.</p>
            </div>

            <a href="adicionar_produto.php" class="btn btn-success">
                + Adicionar Produto
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">

                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>Categoria</th>
                                <th>Preço</th>
                                <th>Estoque</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($produtos as $produto): ?>

                                <tr>
                                    <td><?= $produto['id'] ?></td>

                                    <td>
                                        <strong><?= htmlspecialchars($produto['nome']) ?></strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($produto['categoria'] ?? 'Sem categoria') ?>
                                    </td>

                                    <td>
                                        R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                                    </td>

                                    <td><?= $produto['estoque'] ?></td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">

                                            <a
                                                href="editar_produto.php?id=<?= $produto['id'] ?>"
                                                class="btn btn-sm btn-primary"
                                            >
                                                Editar
                                            </a>

                                            <form
                                                action="excluir_produto.php"
                                                method="POST"
                                                onsubmit="return confirm('Deseja excluir este produto?');"
                                            >
                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= $produto['id'] ?>"
                                                >

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Excluir
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                            <?php if (count($produtos) === 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Nenhum produto cadastrado.
                                    </td>
                                </tr>
                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    </main>

</body>
</html>