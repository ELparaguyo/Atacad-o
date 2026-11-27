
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

$id = (int) ($_GET['id'] ?? 0);

$consulta = $pdo->prepare("SELECT * FROM produtos WHERE id = ?");
$consulta->execute([$id]);

$produto = $consulta->fetch(PDO::FETCH_ASSOC);

if (!$produto) {
    die("Produto não encontrado.");
}

$categorias = $pdo->query(
    "SELECT * FROM categorias ORDER BY nome"
)->fetchAll(PDO::FETCH_ASSOC);

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    $preco = (float) ($_POST['preco'] ?? 0);
    $estoque = (int) ($_POST['estoque'] ?? 0);
    $categoria = (int) ($_POST['categoria'] ?? 0);

    if ($nome !== '' && $preco > 0 && $estoque >= 0) {

        $consulta = $pdo->prepare(
            "UPDATE produtos
             SET nome = ?, descricao = ?, preco = ?,
                 estoque = ?, categoria_id = ?
             WHERE id = ?"
        );

        $consulta->execute([
            $nome,
            $descricao,
            $preco,
            $estoque,
            $categoria,
            $id
        ]);

        header('Location: produtos.php');
        exit;

    } else {
        $mensagem = 'Preencha os campos corretamente.';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Produto - Atacadão</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary shadow-sm">
        <div class="container">
            <span class="navbar-brand fw-bold">ATACADÃO | ADMIN</span>

            <a href="produtos.php" class="btn btn-outline-light">
                Voltar aos produtos
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <div class="card shadow-sm mx-auto" style="max-width: 650px;">
            <div class="card-body p-4">

                <h1 class="fw-bold mb-4">Editar Produto</h1>

                <?php if ($mensagem !== ''): ?>
                    <div class="alert alert-danger">
                        <?= htmlspecialchars($mensagem) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Nome:</label>
                        <input
                            type="text"
                            name="nome"
                            class="form-control"
                            value="<?= htmlspecialchars($produto['nome']) ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição:</label>
                        <textarea
                            name="descricao"
                            class="form-control"
                            rows="3"
                        ><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preço:</label>
                        <input
                            type="number"
                            name="preco"
                            class="form-control"
                            step="0.01"
                            min="0.01"
                            value="<?= $produto['preco'] ?>"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estoque:</label>
                        <input
                            type="number"
                            name="estoque"
                            class="form-control"
                            min="0"
                            value="<?= $produto['estoque'] ?>"
                            required
                        >
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Categoria:</label>

                        <select name="categoria" class="form-select" required>

                            <?php foreach ($categorias as $categoria): ?>

                                <option
                                    value="<?= $categoria['id'] ?>"
                                    <?= $categoria['id'] == $produto['categoria_id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars($categoria['nome']) ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Salvar Alterações
                    </button>

                    <a href="produtos.php" class="btn btn-outline-secondary w-100 mt-2">
                        Cancelar
                    </a>

                </form>

            </div>
        </div>

    </main>

</body>
</html>
