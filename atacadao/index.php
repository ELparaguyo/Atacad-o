
<?php
session_start();

require_once 'config/conexao.php';

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

$busca = $_GET['busca'] ?? '';
$categoria = $_GET['categoria'] ?? '';

$sql = "SELECT * FROM produtos WHERE nome LIKE ?";
$parametros = ["%$busca%"];

if ($categoria !== '') {
    $sql .= " AND categoria_id = ?";
    $parametros[] = $categoria;
}

$consulta = $pdo->prepare($sql);
$consulta->execute($parametros);

$produtos = $consulta->fetchAll(PDO::FETCH_ASSOC);

$categorias = $pdo->query("SELECT * FROM categorias")->fetchAll(PDO::FETCH_ASSOC);

$totalItens = 0;

foreach ($_SESSION['carrinho'] as $item) {
    $totalItens += $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atacadão | Sua loja online</title>

    <link rel="stylesheet" href="atacadao.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header>
    <div class="topo">
        <div class="logo">ATACADÃO</div>

        <form method="GET" action="index.php">
            <input
                type="text"
                name="busca"
                class="busca"
                placeholder="O que você está procurando..."
                value="<?= htmlspecialchars($busca) ?>"
            >
            <button type="submit">Buscar</button>
        </form>

        <div class="carrinho">
            🛒 <a href="carrinho.php">Carrinho</a>
            (<span id="quantidade-carrinho"><?= $totalItens ?></span>)
        </div>

        <?php if (isset($_SESSION['usuario_id'])): ?>

            <span>Olá, <?= htmlspecialchars($_SESSION['usuario_nome']) ?>!</span>
            <a href="logout.php">Sair</a>

        <?php else: ?>

            <a href="login.php">Entrar</a>
            <a href="cadastro.php">Cadastrar</a>

        <?php endif; ?>
    </div>
</header>

<main>

    <form method="GET" action="index.php">

        <input
            type="text"
            name="busca"
            placeholder="Pesquisar produto..."
            value="<?= htmlspecialchars($busca) ?>"
        >

        <select name="categoria">
            <option value="">Todas as categorias</option>

            <?php foreach ($categorias as $cat): ?>
                <option
                    value="<?= $cat['id'] ?>"
                    <?= $categoria == $cat['id'] ? 'selected' : '' ?>
                >
                    <?= htmlspecialchars($cat['nome']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <button type="submit">Filtrar</button>

    </form>

    <h2>Ofertas para você</h2>
    <p>Encontre tudo o que você precisa em um só lugar.</p>

    <section class="produtos">

        <?php foreach ($produtos as $produto): ?>

            <div class="produto">

                <div class="imagem">🛍️</div>

                <h3>
                    <a href="produto.php?id=<?= $produto['id'] ?>">
                        <?= htmlspecialchars($produto['nome']) ?>
                    </a>
                </h3>

                <p><?= htmlspecialchars($produto['descricao']) ?></p>

                <p>
                    R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                </p>

                <p>Estoque: <?= $produto['estoque'] ?></p>

                <form class="form-adicionar">

                    <input
                        type="hidden"
                        name="id"
                        value="<?= $produto['id'] ?>"
                    >

                    <button type="submit" class="btn btn-success">
                        Adicionar ao carrinho
                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    </section>

</main>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="notificacaoCarrinho" class="toast">
        <div class="toast-header">
            <strong class="me-auto">ATACADÃO</strong>
            <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
        </div>

        <div class="toast-body" id="mensagemCarrinho"></div>
    </div>
</div>

<script src="carrinho.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.querySelectorAll('.form-adicionar').forEach(form => {

    form.addEventListener('submit', async function(event) {

        event.preventDefault();

        const dados = new FormData(this);

        try {

            const resposta = await fetch('adicionar.php', {
                method: 'POST',
                body: dados
            });

            const resultado = await resposta.json();

            document.getElementById('quantidade-carrinho').textContent =
                resultado.quantidade;

            document.getElementById('mensagemCarrinho').textContent =
                resultado.mensagem;

            const toast = bootstrap.Toast.getOrCreateInstance(
                document.getElementById('notificacaoCarrinho')
            );

            toast.show();

        } catch (erro) {

            alert('Não foi possível adicionar o produto.');

        }

    });

});
</script>

</body>
</html>
